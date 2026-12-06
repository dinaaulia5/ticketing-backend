<?php

namespace App\Http\Controllers\Ticket;

use App\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ticket\TicketRequest;
use App\Http\Resources\Ticket\TicketResource;
use App\Models\Asset\Asset;
use App\Models\Asset\AssetAssignment;
use App\Models\Master\Category;
use App\Models\Ticket\ServiceRequest;
use App\Models\Ticket\SlaPolicy;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketAsset;
use App\Models\Ticket\TicketHistory;
use App\Models\Ticket\TicketSlaTracking;
use App\Services\Notification\TicketNotificationService;
use App\Services\Ticket\TicketAttachmentService;
use App\Services\Ticket\TicketAutoAssignmentService;
use App\Services\Ticket\TicketCategoryClassifierService;
use App\Supports\Pages\Ticket\TicketPage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Response;
use Throwable;

class TicketController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();
        $canViewAll = $user && ($user->hasRole(['Super Admin', 'super-admin']) || $user->can('tickets.view-all'));

        $query = Ticket::query();
        if (! $canViewAll && $user) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        // Data Statistik
        $statistics = [
            'total' => (clone $query)->count(),
            'open' => (clone $query)->where('status', 'open')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'resolved' => (clone $query)->where('status', 'resolved')->count(),
            'closed' => (clone $query)->where('status', 'closed')->count(),
        ];

        // Data Kategori dan Subsystem
        $categories = Category::query()
            ->select(['id', 'name'])
            ->with([
                'subsystems:id,category_id,name',
            ])
            ->get();

        // Aset yang dipegang oleh user yang login (Personal Assets)
        $userAssets = [];
        if ($user && $user->employee_id) {
            $userAssets = AssetAssignment::query()
                ->where('employee_id', $user->employee_id)
                ->whereNull('returned_at')
                ->with('asset:id,asset_code,name,brand,model,serial_number')
                ->get()
                ->map(fn($assignment) => $assignment->asset)
                ->filter()
                ->values();
        }

        // Daftar Aset Perusahaan untuk opsi umum
        $companyAssets = Asset::query()
            ->select(['id', 'asset_code', 'name', 'brand', 'model'])
            ->orderBy('name')
            ->limit(100)
            ->get();

        $allowedSortFields = ['edf', 'ticket_number', 'title', 'type', 'priority', 'status', 'created_at'];
        $requestedField = (string) request()->input('field', 'edf');
        $field = in_array($requestedField, $allowedSortFields, true) ? $requestedField : 'edf';
        $direction = strtolower((string) request()->input('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

        $ticketsQuery = (clone $query)
            ->with([
                'user',
                'creator',
                'category',
                'subsystem',
                'serviceRequest',
                'slaTracking.policy',
                'assets',
            ])
            ->filter(request()->only(['search']));

        if ($field === 'edf') {
            $ticketsQuery->orderByEdf($direction);
        } else {
            $ticketsQuery->sorting([
                'field' => $field,
                'direction' => $direction,
            ]);
        }

        $tickets = $ticketsQuery
            ->paginate(request()->load ?? 10)
            ->withQueryString();

        return inertia('Tickets/Index', [
            'pageSettings' => fn() => TicketPage::index(),

            'tickets' => fn() => TicketResource::collection($tickets)
                ->additional([
                    'meta' => [
                        'has_pages' => $tickets->hasPages(),
                    ],
                ]),

            'statistics' => fn() => $statistics,

            'categories' => fn() => $categories,

            'userAssets' => fn() => $userAssets,

            'companyAssets' => fn() => $companyAssets,

            'state' => fn() => [
                'page' => request()->page ?? 1,
                'search' => request()->search ?? '',
                'load' => request()->load ?? 10,
                'field' => $field,
                'direction' => $direction,
            ],

            'items' => fn() => TicketPage::breadcrumbs(),
        ]);
    }

    public function show(Ticket $ticket): Response
    {
        $user = Auth::user();
        $canViewAll = $user && ($user->hasRole(['Super Admin', 'super-admin']) || $user->can('tickets.view-all'));

        if (! $canViewAll && $user && $ticket->user_id !== $user->id && $ticket->created_by !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses tiket ini.');
        }

        $ticket->load([
            'user.employee',
            'creator.employee',
            'category',
            'subsystem',
            'attachments.uploader',
            'assignments.technician.employee',
            'assignments.assigner',
            'comments.user',
            'histories.user',
            'serviceRequest',
            'slaTracking.policy',
            'assets',
        ]);

        $categories = Category::query()
            ->select(['id', 'name'])
            ->with(['subsystems:id,category_id,name'])
            ->get();

        $technicians = \App\Models\User::query()
            ->select(['id', 'name', 'email'])
            ->orderBy('name')
            ->get();

        return inertia('Tickets/Detail', [
            'ticket' => fn() => (new TicketResource($ticket))->resolve(),
            'pageSettings' => fn() => TicketPage::show($ticket),
            'categories' => fn() => $categories,
            'technicians' => fn() => $technicians,
            'state' => fn() => [
                'page' => request()->page ?? 1,
                'search' => request()->search ?? '',
                'load' => request()->load ?? 10,
                'field' => request()->field ?? 'created_at',
                'direction' => request()->direction ?? 'desc',
            ],

            'items' => fn() => TicketPage::showBreadcrumbs()
        ]);
    }

    public function store(
        TicketRequest $request,
        TicketAttachmentService $attachmentService,
        TicketNotificationService $notificationService,
        TicketAutoAssignmentService $autoAssignmentService
    ): RedirectResponse
    {
        $uploadedFiles = [];
        $createdTicket = null;

        try {
            DB::transaction(function () use ($request, $attachmentService, &$uploadedFiles, &$createdTicket) {
                $user = Auth::user();

                // Hitung Priority matriks ITIL berdasarkan Impact & Urgency
                $urgency = $request->urgency ?? 'medium';
                $impact = $request->impact ?? 'medium';

                $priority = 'medium';
                if ($impact === 'high' && $urgency === 'high') {
                    $priority = 'critical';
                } elseif (($impact === 'high' && $urgency === 'medium') || ($impact === 'medium' && $urgency === 'high')) {
                    $priority = 'high';
                } elseif ($impact === 'low' && $urgency === 'low') {
                    $priority = 'low';
                } else {
                    $priority = 'medium';
                }

                // Deskripsi: fallback ke justification jika service_request dan description kosong
                $description = $request->description;
                if (empty($description) && $request->ticket_type === 'service_request') {
                    $description = $request->justification ?? ('Permintaan: ' . ($request->item_name ?? ''));
                }

                $ticket = Ticket::create([
                    'ticket_number' => Ticket::generateTicketNumber(),
                    'user_id' => $user->id,
                    'created_by' => $user->id,
                    'ticket_type' => $request->ticket_type,
                    'category_id' => $request->category_id,
                    'subsystem_id' => $request->subsystem_id,
                    'title' => $request->title,
                    'description' => $description,
                    'impact' => $impact,
                    'urgency' => $urgency,
                    'priority' => $priority,
                    'status' => 'open',
                    'source' => 'web',
                ]);

                $createdTicket = $ticket;

                // Simpan detail Service Request jika jenis tiket service_request
                if ($request->ticket_type === 'service_request') {
                    ServiceRequest::create([
                        'ticket_id' => $ticket->id,
                        'request_type' => $request->request_type,
                        'item_name' => $request->item_name,
                        'quantity' => $request->quantity ?? 1,
                        'needed_at' => $request->needed_at,
                        'justification' => $request->justification,
                        'details' => $request->details ?? null,
                    ]);
                }

                // Simpan tautan Aset Terkait jika dipilih
                if ($request->filled('asset_id')) {
                    TicketAsset::create([
                        'ticket_id' => $ticket->id,
                        'asset_id' => $request->asset_id,
                        'relation_type' => $request->ticket_type === 'incident' ? 'affected' : 'requested_for',
                        'notes' => $request->asset_notes,
                    ]);
                }

                // Otomatis Pasang SLA Tracking berdasarkan SlaPolicy
                $slaPolicy = SlaPolicy::query()
                    ->where('priority', $priority)
                    ->where('is_active', true)
                    ->first();

                if ($slaPolicy) {
                    $now = now();
                    TicketSlaTracking::create([
                        'ticket_id' => $ticket->id,
                        'sla_policy_id' => $slaPolicy->id,
                        'start_time' => $now,
                        'due_time' => (clone $now)->addMinutes($slaPolicy->resolution_time),
                        'status' => 'running',
                    ]);
                }

                // Riwayat Pembuatan Tiket
                TicketHistory::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $user->id,
                    'activity' => 'created',
                    'field' => 'status',
                    'old_value' => null,
                    'new_value' => 'open',
                    'description' => 'Tiket ' . ($request->ticket_type === 'incident' ? 'Incident' : 'Service Request') . ' berhasil dibuat.',
                ]);

                // Upload Lampiran
                if ($request->hasFile('attachments')) {
                    $uploadedFiles = $attachmentService->store($ticket, $request->file('attachments'), $user);
                }
            });

            // Auto-Assignment Teknisi & Notifikasi
            if ($createdTicket) {
                // 1. Jalankan algoritma Least-Loaded untuk menugaskan teknisi secara otomatis
                $autoAssignmentService->assignAutomatically($createdTicket, Auth::id());

                // 2. Kirim notifikasi pembuatan tiket ke pemohon
                $createdTicket->load(['creator.employee', 'slaTracking']);
                $notificationService->notifyCreated($createdTicket);
            }

            flashMessage(MessageType::CREATED->message('Ticket'));
            return to_route('tickets.index');
        } catch (Throwable $e) {
            $attachmentService->deleteFiles($uploadedFiles);

            report($e);
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');
            return back()->withInput();
        }
    }

    public function update(TicketRequest $request, string $id): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request, $id) {
                $ticket = Ticket::query()->findOrFail($id);

                $urgency = $request->urgency ?? $ticket->urgency ?? 'medium';
                $impact = $request->impact ?? $ticket->impact ?? 'medium';

                $priority = 'medium';
                if ($impact === 'high' && $urgency === 'high') {
                    $priority = 'critical';
                } elseif (($impact === 'high' && $urgency === 'medium') || ($impact === 'medium' && $urgency === 'high')) {
                    $priority = 'high';
                } elseif ($impact === 'low' && $urgency === 'low') {
                    $priority = 'low';
                } else {
                    $priority = 'medium';
                }

                $ticket->update([
                    'ticket_type' => $request->ticket_type,
                    'category_id' => $request->category_id,
                    'subsystem_id' => $request->subsystem_id,
                    'title' => $request->title,
                    'description' => $request->description ?? $ticket->description,
                    'impact' => $impact,
                    'urgency' => $urgency,
                    'priority' => $priority,
                ]);

                // Update or create service request record if service_request
                if ($request->ticket_type === 'service_request') {
                    ServiceRequest::updateOrCreate(
                        ['ticket_id' => $ticket->id],
                        [
                            'request_type' => $request->request_type,
                            'item_name' => $request->item_name,
                            'quantity' => $request->quantity ?? 1,
                            'needed_at' => $request->needed_at,
                            'justification' => $request->justification,
                        ]
                    );
                }

                // Update asset if provided
                if ($request->filled('asset_id')) {
                    TicketAsset::updateOrCreate(
                        ['ticket_id' => $ticket->id],
                        [
                            'asset_id' => $request->asset_id,
                            'relation_type' => $request->ticket_type === 'incident' ? 'affected' : 'requested_for',
                            'notes' => $request->asset_notes,
                        ]
                    );
                }
            });

            flashMessage(MessageType::UPDATED->message('Tiket'));

            return to_route('tickets.index');
        } catch (Throwable $e) {
            flashMessage(
                MessageType::ERROR->message(error: $e->getMessage()),
                'error'
            );

            return to_route('tickets.index');
        }
    }

    public function destroy(string $id)
    {
        try {
            $ticket = Ticket::query()->findOrFail($id);
            $ticket->delete();

            flashMessage(
                MessageType::DELETE->message('Tiket')
            );

            return to_route('tickets.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');
            return to_route('tickets.index');
        }
    }

    public function updateStatus(\Illuminate\Http\Request $request, Ticket $ticket, TicketNotificationService $notificationService): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'string', \Illuminate\Validation\Rule::in(['open', 'in_progress', 'pending', 'resolved', 'closed'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $oldStatus = $ticket->status;
        $newStatus = $request->status;

        if ($oldStatus === $newStatus) {
            return back();
        }

        $now = now();
        $updateData = ['status' => $newStatus];
        $slaTracking = $ticket->slaTracking;

        // =========================================================================
        // ALGORITMA PENYESUAIAN SLA TIMER (PAUSE, RESUME, RESOLVE)
        // =========================================================================
        if ($slaTracking) {
            if (in_array($newStatus, ['resolved', 'closed'])) {
                // KASUS A: Tiket Selesai / Ditutup
                $updateData['closed_at'] = $now;

                $finalDueTime = $slaTracking->due_time;
                $additionalPausedSeconds = 0;

                // Jika saat selesai statusnya masih paused, hitung durasi jedanya
                if ($slaTracking->status === 'paused' && $slaTracking->paused_at) {
                    $additionalPausedSeconds = max(0, (int) $slaTracking->paused_at->diffInSeconds($now, false));
                    if ($finalDueTime) {
                        $finalDueTime = $finalDueTime->copy()->addSeconds($additionalPausedSeconds);
                    }
                }

                $isMet = $finalDueTime ? $now->lte($finalDueTime) : true;

                $slaTracking->update([
                    'due_time' => $finalDueTime,
                    'resolved_time' => $now,
                    'status' => $isMet ? 'achieved' : 'breached',
                    'paused_at' => null,
                    'total_paused_seconds' => ($slaTracking->total_paused_seconds ?? 0) + $additionalPausedSeconds,
                ]);
            } elseif ($newStatus === 'pending') {
                // KASUS B: Tiket Masuk Pending (Menunggu Sparepart / Vendor / Respon User)
                // Timer SLA di-PAUSE jika saat ini masih berjalan
                if ($slaTracking->status === 'running') {
                    $slaTracking->update([
                        'status' => 'paused',
                        'paused_at' => $now,
                    ]);
                }
            } else {
                // KASUS C: Tiket Kembali Dikerjakan (In Progress / Open) dari kondisi Pending
                // Timer SLA di-RESUME dan batas waktu (due_time) diperpanjang sejumlah durasi jeda
                if ($slaTracking->status === 'paused') {
                    $pausedSeconds = $slaTracking->paused_at ? max(0, (int) $slaTracking->paused_at->diffInSeconds($now, false)) : 0;
                    $newDueTime = $slaTracking->due_time
                        ? $slaTracking->due_time->copy()->addSeconds($pausedSeconds)
                        : null;

                    $slaTracking->update([
                        'status' => 'running',
                        'due_time' => $newDueTime,
                        'paused_at' => null,
                        'total_paused_seconds' => ($slaTracking->total_paused_seconds ?? 0) + $pausedSeconds,
                        'near_breach_notified_at' => null,
                    ]);
                }
            }
        }

        $ticket->update($updateData);

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'activity' => 'status_changed',
            'field' => 'status',
            'old_value' => $oldStatus,
            'new_value' => $newStatus,
            'description' => $request->notes ?? ('Status tiket diubah dari ' . ucfirst(str_replace('_', ' ', $oldStatus)) . ' menjadi ' . ucfirst(str_replace('_', ' ', $newStatus)) . '.'),
        ]);

        // Kirim Notifikasi (Email & WhatsApp) ke Pemohon
        $ticket->load(['creator.employee', 'slaTracking']);
        $notificationService->notifyStatusUpdated($ticket, $newStatus, $request->notes);

        flashMessage('Status tiket berhasil diperbarui.');

        return back();
    }

    public function assignTechnician(\Illuminate\Http\Request $request, Ticket $ticket, TicketNotificationService $notificationService): RedirectResponse
    {
        $request->validate([
            'technician_id' => ['required', 'uuid', 'exists:users,id'],
            'assignment_role' => ['required', 'string', \Illuminate\Validation\Rule::in(['primary', 'supporting'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        // If assigning primary, unassign existing active primary
        if ($request->assignment_role === 'primary') {
            \App\Models\Ticket\TicketAssignment::where('ticket_id', $ticket->id)
                ->where('assignment_role', 'primary')
                ->whereNull('unassigned_at')
                ->update(['unassigned_at' => now()]);
        }

        \App\Models\Ticket\TicketAssignment::create([
            'ticket_id' => $ticket->id,
            'technician_id' => $request->technician_id,
            'assigned_by' => Auth::id(),
            'assignment_role' => $request->assignment_role,
            'assigned_at' => now(),
            'notes' => $request->notes,
        ]);

        // If ticket was open, auto-transition to in_progress
        if ($ticket->status === 'open') {
            $ticket->update(['status' => 'in_progress']);

            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'activity' => 'status_changed',
                'field' => 'status',
                'old_value' => 'open',
                'new_value' => 'in_progress',
                'description' => 'Status otomatis diubah ke In Progress setelah penugasan teknisi.',
            ]);
        }

        $technician = \App\Models\User::with('employee')->find($request->technician_id);

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'activity' => 'assignment_created',
            'description' => 'Teknisi ' . ($technician?->name ?? '') . ' ditugaskan sebagai PIC ' . ($request->assignment_role === 'primary' ? 'Utama' : 'Pendukung') . '.',
        ]);

        // Kirim Notifikasi (Email & WhatsApp) ke Teknisi & Pemohon
        $ticket->load(['creator.employee', 'slaTracking']);
        if ($technician) {
            $notificationService->notifyAssigned($ticket, $technician, $request->assignment_role);
        }

        flashMessage('Teknisi berhasil ditugaskan.');

        return back();
    }

    /**
     * Prediksi kategori tiket secara otomatis menggunakan TF-IDF + Random Forest.
     */
    public function predictCategory(Request $request, TicketCategoryClassifierService $classifier): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $prediction = $classifier->predict(
            $validated['title'],
            $validated['description'] ?? null
        );

        return response()->json($prediction);
    }
}
