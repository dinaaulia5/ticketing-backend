<?php

namespace App\Http\Controllers\Procurement;

use App\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Procurement\ApprovalFormRequest;
use App\Http\Requests\Procurement\ProcurementRequestFormRequest;
use App\Http\Resources\Procurement\ProcurementRequestResource;
use App\Models\Procurement\Approval;
use App\Models\Procurement\ProcurementRequest;
use App\Models\Ticket\Ticket;
use App\Supports\Pages\Procurement\ProcurementPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Response;
use Throwable;

class ProcurementRequestController extends Controller
{
    public function index(): Response
    {
        $requests = ProcurementRequest::query()
            ->with([
                'ticket:id,ticket_number,title',
                'requestedBy:id,name,email',
                'latestApproval.approver:id,name,email',
                'approvals.approver:id,name,email',
            ])
            ->filter(request()->only(['search']))
            ->sorting(request()->only(['field', 'direction']))
            ->paginate(request()->load ?? 10)
            ->withQueryString();

        $tickets = Ticket::query()
            ->select(['id', 'ticket_number', 'title'])
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $totalCount = ProcurementRequest::count();
        $pendingCount = ProcurementRequest::where('status', 'pending')->count();
        $approvedCount = ProcurementRequest::where('status', 'approved')->count();
        $rejectedCount = ProcurementRequest::where('status', 'rejected')->count();

        return inertia('Procurement/Index', [
            'pageSettings' => fn() => ProcurementPage::index(),
            'procurements' => fn() => ProcurementRequestResource::collection($requests)
                ->additional([
                    'meta' => [
                        'has_pages' => $requests->hasPages(),
                    ],
                ]),
            'statistics' => fn() => [
                'total' => $totalCount,
                'pending' => $pendingCount,
                'approved' => $approvedCount,
                'rejected' => $rejectedCount,
            ],
            'tickets' => fn() => $tickets,
            'state' => fn() => [
                'page' => request()->page ?? 1,
                'search' => request()->search ?? '',
                'load' => request()->load ?? 10,
                'field' => request()->field ?? 'created_at',
                'direction' => request()->direction ?? 'desc',
            ],
            'items' => fn() => ProcurementPage::breadcrumbs(),
        ]);
    }

    public function store(ProcurementRequestFormRequest $request): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request) {
                ProcurementRequest::create([
                    'ticket_id' => $request->ticket_id ?: null,
                    'title' => $request->title,
                    'description' => $request->description,
                    'status' => 'pending',
                    'requested_by' => auth()->id(),
                ]);
            });

            flashMessage('Permintaan pengadaan berhasil diajukan.', 'success');

            return to_route('procurement-requests.index');
        } catch (Throwable $e) {
            flashMessage('Gagal mengajukan permintaan pengadaan: ' . $e->getMessage(), 'error');

            return to_route('procurement-requests.index');
        }
    }

    public function update(ProcurementRequestFormRequest $request, string $id): RedirectResponse
    {
        try {
            $procurement = ProcurementRequest::findOrFail($id);

            if ($procurement->status !== 'pending') {
                flashMessage('Pengajuan yang sudah diproses tidak dapat diubah.', 'warning');
                return to_route('procurement-requests.index');
            }

            $procurement->update([
                'ticket_id' => $request->ticket_id ?: null,
                'title' => $request->title,
                'description' => $request->description,
            ]);

            flashMessage('Permintaan pengadaan berhasil diperbarui.', 'success');

            return to_route('procurement-requests.index');
        } catch (Throwable $e) {
            flashMessage('Gagal memperbarui pengadaan: ' . $e->getMessage(), 'error');

            return to_route('procurement-requests.index');
        }
    }

    /**
     * Store approval decision (Approved / Rejected) from Manager / Approver.
     */
    public function approve(ApprovalFormRequest $request, string $id): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request, $id) {
                $procurement = ProcurementRequest::query()->lockForUpdate()->findOrFail($id);

                Approval::create([
                    'procurement_request_id' => $procurement->id,
                    'approver_id' => auth()->id(),
                    'status' => $request->status,
                    'note' => $request->note,
                    'approved_at' => now(),
                    'created_at' => now(),
                ]);

                $procurement->update([
                    'status' => $request->status,
                ]);
            });

            $label = $request->status === 'approved' ? 'disetujui' : 'ditolak';

            flashMessage("Permintaan pengadaan berhasil {$label}.", 'success');

            return to_route('procurement-requests.index');
        } catch (Throwable $e) {
            flashMessage('Gagal memproses persetujuan: ' . $e->getMessage(), 'error');

            return to_route('procurement-requests.index');
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $procurement = ProcurementRequest::findOrFail($id);

            if ($procurement->status !== 'pending') {
                flashMessage('Hanya pengajuan dengan status Menunggu Persetujuan yang dapat dihapus.', 'warning');
                return to_route('procurement-requests.index');
            }

            $procurement->delete();

            flashMessage('Permintaan pengadaan berhasil dibatalkan dan dihapus.', 'success');

            return to_route('procurement-requests.index');
        } catch (Throwable $e) {
            flashMessage('Gagal menghapus pengajuan: ' . $e->getMessage(), 'error');

            return to_route('procurement-requests.index');
        }
    }
}
