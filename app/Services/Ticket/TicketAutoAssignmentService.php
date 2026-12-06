<?php

namespace App\Services\Ticket;

use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketAssignment;
use App\Models\Ticket\TicketHistory;
use App\Models\User;
use App\Services\Notification\TicketNotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TicketAutoAssignmentService
{
    public function __construct(
        protected TicketNotificationService $notificationService
    ) {}

    /**
     * Menjalankan algoritma Least-Loaded untuk menugaskan teknisi secara otomatis
     */
    public function assignAutomatically(Ticket $ticket, ?string $assignedBy = null): ?User
    {
        // 1. Eksekusi pencarian teknisi paling senggang
        $technician = $this->findLeastLoadedTechnician();

        if (! $technician) {
            Log::info("Auto-assignment: Belum ada teknisi aktif yang tersedia untuk tiket #{$ticket->ticket_number}");
            return null;
        }

        DB::transaction(function () use ($ticket, $technician, $assignedBy) {
            // 2. Buat record penugasan sebagai PIC Utama (primary)
            TicketAssignment::create([
                'ticket_id' => $ticket->id,
                'technician_id' => $technician->id,
                'assigned_by' => $assignedBy ?? $technician->id,
                'assignment_role' => 'primary',
                'assigned_at' => now(),
                'notes' => 'Penugasan otomatis oleh sistem berdasarkan beban kerja terendah (Least-Loaded Algorithm).',
            ]);

            // 3. Otomatis ubah status tiket dari 'open' ke 'in_progress'
            if ($ticket->status === 'open') {
                $ticket->update(['status' => 'in_progress']);

                TicketHistory::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $assignedBy ?? $technician->id,
                    'activity' => 'status_changed',
                    'field' => 'status',
                    'old_value' => 'open',
                    'new_value' => 'in_progress',
                    'description' => 'Status otomatis diubah ke In Progress setelah penugasan teknisi oleh sistem.',
                ]);
            }

            // 4. Catat riwayat penugasan
            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'user_id' => $assignedBy ?? $technician->id,
                'activity' => 'assignment_created',
                'description' => "Teknisi {$technician->name} otomatis ditugaskan oleh sistem sebagai PIC Utama.",
            ]);
        });

        // 5. Kirim notifikasi (Email & WhatsApp) ke teknisi terpilih
        $ticket->load(['creator.employee', 'slaTracking']);
        $this->notificationService->notifyAssigned($ticket, $technician, 'primary');

        return $technician;
    }

    /**
     * Algoritma Pencarian: Mengambil 1 teknisi dengan beban tiket aktif paling sedikit
     */
    public function findLeastLoadedTechnician(): ?User
    {
        // 1. Coba cari teknisi berdasarkan Role Spatie (Teknisi / IT Support)
        $technician = User::query()
            ->whereHas('roles', function ($q) {
                $q->whereIn('name', ['Teknisi', 'IT Support', 'teknisi', 'it-support', 'Staff IT', 'Admin IT']);
            })
            ->withCount([
                'assignments as active_tickets_count' => function ($q) {
                    $q->whereNull('unassigned_at')
                        ->whereHas('ticket', function ($qt) {
                            $qt->whereIn('status', ['open', 'in_progress', 'pending']);
                        });
                }
            ])
            ->orderBy('active_tickets_count', 'asc')
            ->first();

        if ($technician) {
            return $technician;
        }

        // 2. Fallback: Cari user dari Departemen IT (misal di seeder/data awal role belum ter-assign)
        return User::query()
            ->whereHas('employee', function ($q) {
                $q->where('departement_code', 'IT')
                    ->orWhere('position', 'like', '%IT%')
                    ->orWhere('division', 'like', '%Teknologi Informasi%');
            })
            ->withCount([
                'assignments as active_tickets_count' => function ($q) {
                    $q->whereNull('unassigned_at')
                        ->whereHas('ticket', function ($qt) {
                            $qt->whereIn('status', ['open', 'in_progress', 'pending']);
                        });
                }
            ])
            ->orderBy('active_tickets_count', 'asc')
            ->first();
    }
}
