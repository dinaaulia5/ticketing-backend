<?php

namespace App\Console\Commands;

use App\Services\Ticket\SlaMonitorService;
use Illuminate\Console\Command;

class CheckTicketSlaCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tickets:check-sla
                            {--threshold=75 : Persentase waktu SLA terpakai untuk memicu peringatan near-breach}';

    /**
     * The console command description.
     */
    protected $description = 'Periksa SLA tiket aktif, tandai SLA yang terlampaui (breached), dan kirim peringatan mendekati batas waktu';

    public function handle(SlaMonitorService $slaMonitorService): int
    {
        $threshold = (int) $this->option('threshold');
        $stats = $slaMonitorService->checkAndNotify($threshold);

        $this->info(sprintf(
            'Pemeriksaan SLA selesai | Diperiksa: %d | Peringatan Mendekati SLA: %d | Ditandai Breached: %d',
            $stats['checked'],
            $stats['near_breach'],
            $stats['breached']
        ));

        return self::SUCCESS;
    }
}
