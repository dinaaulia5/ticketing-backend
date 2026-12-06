<?php

namespace App\Services\Ticket;

use App\Models\Ticket\TicketSlaTracking;
use App\Services\Notification\TicketNotificationService;
use Carbon\CarbonInterface;

class SlaMonitorService
{
    public function __construct(
        protected TicketNotificationService $notificationService
    ) {}

    /**
     * Periksa seluruh SLA tiket aktif (`open`, `in_progress`) dengan tracking `running`:
     * - Tandai `breached` + kirim alert jika melewati `due_time`.
     * - Kirim warning `near_breach` jika pemakaian waktu >= `$warningThresholdPercent`%.
     *
     * @return array{checked: int, near_breach: int, breached: int}
     */
    public function checkAndNotify(int $warningThresholdPercent = 75, ?CarbonInterface $now = null): array
    {
        $now ??= now();
        $threshold = max(1, min(99, $warningThresholdPercent));
        $remainingFractionLimit = (100 - $threshold) / 100;

        $stats = [
            'checked' => 0,
            'near_breach' => 0,
            'breached' => 0,
        ];

        $trackings = TicketSlaTracking::query()
            ->with(['ticket.activeAssignments.technician.employee', 'policy'])
            ->where('status', 'running')
            ->whereNotNull('due_time')
            ->whereHas('ticket', fn($q) => $q->whereIn('status', ['open', 'in_progress']))
            ->get();

        foreach ($trackings as $tracking) {
            $stats['checked']++;
            $ticket = $tracking->ticket;

            if (!$ticket || !$tracking->due_time) {
                continue;
            }

            // 1. Sudah melewati tenggat SLA -> tandai breached & kirim notifikasi
            if ($now->gte($tracking->due_time)) {
                $updates = ['status' => 'breached'];

                if (is_null($tracking->breached_notified_at)) {
                    $this->notificationService->notifySlaBreached($ticket);
                    $updates['breached_notified_at'] = $now;
                }

                $tracking->update($updates);
                $stats['breached']++;
                continue;
            }

            // 2. Belum melewati tenggat -> cek ambang batas near-breach
            $startTime = $tracking->start_time ?? $tracking->created_at ?? $now;
            $totalWindowSeconds = max(60, $startTime->diffInSeconds($tracking->due_time, false));
            $remainingSeconds = max(0, $now->diffInSeconds($tracking->due_time, false));

            if ($remainingSeconds <= ($totalWindowSeconds * $remainingFractionLimit) && is_null($tracking->near_breach_notified_at)) {
                $remainingMinutes = (int) ceil($remainingSeconds / 60);
                $this->notificationService->notifySlaNearBreach($ticket, $remainingMinutes);
                $tracking->update(['near_breach_notified_at' => $now]);
                $stats['near_breach']++;
            }
        }

        return $stats;
    }
}
