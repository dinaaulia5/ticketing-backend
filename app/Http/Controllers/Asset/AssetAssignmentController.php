<?php

namespace App\Http\Controllers\Asset;

use App\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\AssetAssignmentRequest;
use App\Http\Resources\Asset\AssetAssignmentResource;
use App\Models\Asset\Asset;
use App\Models\Asset\AssetAssignment;
use App\Models\Employee;
use App\Supports\Pages\Asset\AssetAssignmentPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Response;
use Throwable;

class AssetAssignmentController extends Controller
{
    public function index(): Response
    {
        $assignments = AssetAssignment::query()
            ->with([
                'asset:id,asset_code,name,brand,model,serial_number',
                'employee:id,name,nup,division',
                'assignedBy:id,name',
            ])
            ->filter(request()->only(['search']))
            ->sorting(request()->only(['field', 'direction']))
            ->paginate(request()->load ?? 10)
            ->withQueryString();

        $availableAssets = Asset::query()
            ->where('status', 'available')
            ->orderBy('name')
            ->get(['id', 'asset_code', 'name', 'brand', 'model']);

        $employees = Employee::query()
            ->orderBy('name')
            ->get(['id', 'name', 'nup', 'division']);

        $totalActive = AssetAssignment::whereNull('returned_at')->count();
        $totalReturned = AssetAssignment::whereNotNull('returned_at')->count();
        $availableStock = Asset::where('status', 'available')->count();

        return inertia('Asset/Assignment/Index', [
            'pageSettings' => fn() => AssetAssignmentPage::index(),
            'assignments' => fn() => AssetAssignmentResource::collection($assignments)
                ->additional([
                    'meta' => [
                        'has_pages' => $assignments->hasPages(),
                    ],
                ]),
            'statistics' => fn() => [
                'active' => $totalActive,
                'returned' => $totalReturned,
                'available' => $availableStock,
            ],
            'availableAssets' => fn() => $availableAssets,
            'employees' => fn() => $employees,
            'state' => fn() => [
                'page' => request()->page ?? 1,
                'search' => request()->search ?? '',
                'load' => request()->load ?? 10,
                'field' => request()->field ?? 'created_at',
                'direction' => request()->direction ?? 'desc',
            ],
            'items' => fn() => AssetAssignmentPage::breadcrumbs(),
        ]);
    }

    /**
     * Store a new asset assignment (Serah terima aset ke karyawan).
     */
    public function store(AssetAssignmentRequest $request): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request) {
                $asset = Asset::query()
                    ->lockForUpdate()
                    ->findOrFail($request->asset_id);

                if ($asset->status !== 'available') {
                    throw ValidationException::withMessages([
                        'asset_id' => 'Aset tidak tersedia untuk diserahkan (Status saat ini: ' . $asset->status . ').',
                    ]);
                }

                $activeAssignment = AssetAssignment::query()
                    ->where('asset_id', $asset->id)
                    ->whereNull('returned_at')
                    ->exists();

                if ($activeAssignment) {
                    throw ValidationException::withMessages([
                        'asset_id' => 'Aset masih memiliki penugasan aktif.',
                    ]);
                }

                AssetAssignment::create([
                    'asset_id' => $asset->id,
                    'employee_id' => $request->employee_id,
                    'assigned_by' => auth()->id(),
                    'assigned_at' => $request->assigned_at,
                    'notes' => $request->notes,
                ]);

                $asset->update([
                    'status' => 'assigned',
                ]);
            });

            flashMessage(MessageType::CREATED->message('Penyerahan Aset'));

            return to_route('asset-assignments.index');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('asset-assignments.index');
        }
    }

    /**
     * Record asset return (Pengembalian aset ke gudang/IT).
     */
    public function returnAsset(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'returned_at' => ['required', 'date'],
            'condition' => ['required', 'string', 'in:good,fair,damaged'],
            'notes' => ['nullable', 'string'],
        ], [
            'returned_at.required' => 'Tanggal pengembalian wajib diisi.',
            'condition.required' => 'Kondisi fisik saat dikembalikan wajib dipilih.',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $assignment = AssetAssignment::query()
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($assignment->returned_at) {
                    throw ValidationException::withMessages([
                        'returned_at' => 'Aset ini sudah tercatat dikembalikan sebelumnya.',
                    ]);
                }

                $asset = Asset::query()
                    ->lockForUpdate()
                    ->findOrFail($assignment->asset_id);

                $updatedNotes = $assignment->notes;
                if ($request->filled('notes')) {
                    $updatedNotes = ($updatedNotes ? $updatedNotes . "\n" : '') . '[Pengembalian]: ' . $request->notes;
                }

                $assignment->update([
                    'returned_at' => $request->returned_at,
                    'notes' => $updatedNotes,
                ]);

                $newStatus = ($request->condition === 'damaged') ? 'maintenance' : 'available';

                $asset->update([
                    'condition' => $request->condition,
                    'status' => $newStatus,
                ]);
            });

            flashMessage('Aset berhasil dikembalikan ke inventaris.');

            return to_route('asset-assignments.index');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('asset-assignments.index');
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            AssetAssignment::query()->findOrFail($id);

            flashMessage(
                'Riwayat penyerahan aset tidak dapat dihapus demi menjaga integritas audit.',
                'error'
            );

            return to_route('asset-assignments.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('asset-assignments.index');
        }
    }
}
