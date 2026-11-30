<?php

namespace App\Http\Controllers\Asset;

use App\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\AssetMaintenanceRequest;
use App\Http\Resources\Asset\AssetMaintenanceResource;
use App\Models\Asset\Asset;
use App\Models\Asset\AssetMaintenanceLog;
use App\Models\Ticket\Ticket;
use App\Supports\Pages\Asset\AssetMaintenancePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Response;
use Throwable;

class AssetMaintenanceController extends Controller
{
    public function index(): Response
    {
        $maintenances = AssetMaintenanceLog::query()
            ->with([
                'asset:id,asset_code,name,brand,model,status',
                'ticket:id,ticket_number,title',
                'performedBy:id,name',
            ])
            ->filter(request()->only(['search']))
            ->sorting(request()->only(['field', 'direction']))
            ->paginate(request()->load ?? 10)
            ->withQueryString();

        $allAssets = Asset::query()
            ->orderBy('name')
            ->get(['id', 'asset_code', 'name', 'brand', 'model', 'status']);

        $tickets = Ticket::query()
            ->select(['id', 'ticket_number', 'title'])
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $inProgressCount = AssetMaintenanceLog::where('status', 'in_progress')->count();
        $completedCount = AssetMaintenanceLog::where('status', 'completed')->count();
        $totalCostMonth = AssetMaintenanceLog::whereMonth('start_date', now()->month)
            ->whereYear('start_date', now()->year)
            ->sum('cost');

        return inertia('Asset/Maintenance/Index', [
            'pageSettings' => fn() => AssetMaintenancePage::index(),
            'maintenances' => fn() => AssetMaintenanceResource::collection($maintenances)
                ->additional([
                    'meta' => [
                        'has_pages' => $maintenances->hasPages(),
                    ],
                ]),
            'statistics' => fn() => [
                'in_progress' => $inProgressCount,
                'completed' => $completedCount,
                'total_cost_formatted' => 'Rp ' . number_format($totalCostMonth, 0, ',', '.'),
            ],
            'allAssets' => fn() => $allAssets,
            'tickets' => fn() => $tickets,
            'state' => fn() => [
                'page' => request()->page ?? 1,
                'search' => request()->search ?? '',
                'load' => request()->load ?? 10,
                'field' => request()->field ?? 'created_at',
                'direction' => request()->direction ?? 'desc',
            ],
            'items' => fn() => AssetMaintenancePage::breadcrumbs(),
        ]);
    }

    /**
     * Store new asset maintenance log.
     */
    public function store(AssetMaintenanceRequest $request): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request) {
                $asset = Asset::query()->lockForUpdate()->findOrFail($request->asset_id);

                $isCompleted = !empty($request->completion_date) || $request->status === 'completed';

                AssetMaintenanceLog::create([
                    'asset_id' => $asset->id,
                    'ticket_id' => $request->ticket_id,
                    'performed_by' => auth()->id(),
                    'maintenance_type' => $request->maintenance_type,
                    'title' => $request->title,
                    'description' => $request->description,
                    'vendor_name' => $request->vendor_name,
                    'cost' => $request->cost ?? 0,
                    'start_date' => $request->start_date,
                    'completion_date' => $request->completion_date,
                    'status' => $isCompleted ? 'completed' : 'in_progress',
                ]);

                // Update status aset
                if ($isCompleted) {
                    $asset->update([
                        'status' => 'available',
                        'condition' => 'good',
                    ]);
                } else {
                    $asset->update([
                        'status' => 'maintenance',
                    ]);
                }
            });

            flashMessage('Log perawatan aset berhasil dicatat.');

            return to_route('asset-maintenances.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('asset-maintenances.index');
        }
    }

    /**
     * Complete an active maintenance.
     */
    public function complete(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'completion_date' => ['required', 'date'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'condition' => ['required', 'string', 'in:good,fair'],
            'action_taken' => ['nullable', 'string'],
        ], [
            'completion_date.required' => 'Tanggal selesai perbaikan wajib diisi.',
            'condition.required' => 'Kondisi akhir aset setelah servis wajib dipilih.',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $maintenance = AssetMaintenanceLog::query()->lockForUpdate()->findOrFail($id);
                $asset = Asset::query()->lockForUpdate()->findOrFail($maintenance->asset_id);

                $updatedDesc = $maintenance->description;
                if ($request->filled('action_taken')) {
                    $updatedDesc = ($updatedDesc ? $updatedDesc . "\n" : '') . '[Tindakan Selesai]: ' . $request->action_taken;
                }

                $maintenance->update([
                    'status' => 'completed',
                    'completion_date' => $request->completion_date,
                    'cost' => $request->has('cost') && $request->cost !== null ? $request->cost : $maintenance->cost,
                    'description' => $updatedDesc,
                ]);

                $asset->update([
                    'status' => 'available',
                    'condition' => $request->condition,
                ]);
            });

            flashMessage('Perawatan aset berhasil diselesaikan. Aset siap digunakan kembali.');

            return to_route('asset-maintenances.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('asset-maintenances.index');
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $maintenance = AssetMaintenanceLog::query()->findOrFail($id);
            $maintenance->delete();

            flashMessage('Log perawatan aset berhasil dihapus.');

            return to_route('asset-maintenances.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('asset-maintenances.index');
        }
    }
}
