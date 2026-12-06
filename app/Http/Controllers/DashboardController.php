<?php

namespace App\Http\Controllers;

use App\Models\Master\Category;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketSlaTracking;
use App\Supports\Pages\DashboardPage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $userName = $user?->name ?? 'Dina';
        $firstName = explode(' ', trim($userName))[0] ?? 'Dina';
        $canViewAllTickets = $user && ($user->hasRole(['Super Admin', 'super-admin']) || $user->can('tickets.view-all'));

        $statistics = [
            'total_tickets' => 0,
            'total_trend' => 'Data terkini',
            'open_tickets' => 0,
            'in_progress_tickets' => 0,
            'resolved_tickets' => 0,
            'resolved_trend' => '0%',
            'overdue_sla' => 0,
            'overdue_trend' => 'Aman',
        ];

        $trendChart = [
            'categories' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            'series' => [0, 0, 0, 0, 0, 0, 0],
        ];

        $categoryDistribution = [
            'labels' => ['Hardware', 'Jaringan', 'Software & Aplikasi'],
            'series' => [0, 0, 0],
            'counts' => [0, 0, 0],
            'total' => 0,
        ];

        $slaRate = [
            'percentage' => 100,
            'target' => 90,
        ];

        $serviceTypeStats = [
            'incident' => 0,
            'service_request' => 0,
        ];

        $recentTickets = [];

        try {
            $baseQuery = Ticket::query();
            if (! $canViewAllTickets && $user) {
                $baseQuery->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                        ->orWhere('created_by', $user->id);
                });
            }

            // 1. Kartu KPI Utama
            $totalCount = (clone $baseQuery)->count();
            $openCount = (clone $baseQuery)->where('status', 'open')->count();
            $inProgressCount = (clone $baseQuery)->whereIn('status', ['in_progress', 'pending', 'assigned'])->count();
            $resolvedCount = (clone $baseQuery)->whereIn('status', ['resolved', 'closed'])->count();

            // 2. Overdue SLA & Tingkat Kepatuhan SLA (Live dari ticket_sla_tracking)
            $ticketIdsSubQuery = (clone $baseQuery)->select('id');

            $slaQuery = TicketSlaTracking::query()->whereIn('ticket_id', $ticketIdsSubQuery);
            $achievedSla = (clone $slaQuery)->whereIn('status', ['achieved', 'met'])->count();
            $breachedSla = (clone $slaQuery)->where('status', 'breached')->count();
            $runningOverdueSla = (clone $slaQuery)
                ->where('status', 'running')
                ->where('due_time', '<', now())
                ->count();

            $overdueSlaCount = $breachedSla + $runningOverdueSla;
            $evaluatedSlaTotal = $achievedSla + $overdueSlaCount;
            $slaPercentage = $evaluatedSlaTotal > 0
                ? (int) round(($achievedSla / $evaluatedSlaTotal) * 100)
                : 100;

            $resolvedRatio = $totalCount > 0 ? round(($resolvedCount / $totalCount) * 100) : 0;

            // Bandingkan jumlah tiket minggu ini vs minggu lalu untuk label tren
            $thisWeekCount = (clone $baseQuery)->where('created_at', '>=', now()->subDays(7))->count();
            $prevWeekCount = (clone $baseQuery)
                ->whereBetween('created_at', [now()->subDays(14), now()->subDays(7)])
                ->count();

            if ($prevWeekCount > 0) {
                $diffPct = round((($thisWeekCount - $prevWeekCount) / $prevWeekCount) * 100);
                $trendText = ($diffPct >= 0 ? '+' : '') . $diffPct . '% vs minggu lalu';
            } else {
                $trendText = "{$thisWeekCount} tiket 7 hari terakhir";
            }

            $statistics = [
                'total_tickets' => $totalCount,
                'total_trend' => $trendText,
                'open_tickets' => $openCount,
                'in_progress_tickets' => $inProgressCount,
                'resolved_tickets' => $resolvedCount,
                'resolved_trend' => "{$resolvedRatio}% selesai",
                'overdue_sla' => $overdueSlaCount,
                'overdue_trend' => $overdueSlaCount > 0 ? 'Perlu perhatian' : 'Semua tepat waktu',
            ];

            $slaRate = [
                'percentage' => $slaPercentage,
                'target' => 90,
            ];

            // 3. Tren Tiket 7 Hari Terakhir (Live)
            $dayLabels = [
                Carbon::MONDAY => 'Sen',
                Carbon::TUESDAY => 'Sel',
                Carbon::WEDNESDAY => 'Rab',
                Carbon::THURSDAY => 'Kam',
                Carbon::FRIDAY => 'Jum',
                Carbon::SATURDAY => 'Sab',
                Carbon::SUNDAY => 'Min',
            ];

            $trendLabels = [];
            $trendSeries = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $trendLabels[] = $dayLabels[$date->dayOfWeek] ?? $date->format('D');
                $trendSeries[] = (clone $baseQuery)->whereDate('created_at', $date->toDateString())->count();
            }
            $trendChart = [
                'categories' => $trendLabels,
                'series' => $trendSeries,
            ];

            // 4. Distribusi Kategori Tiket (Live)
            $categories = Category::query()->orderBy('name')->get(['id', 'name']);
            if ($categories->isNotEmpty()) {
                $distLabels = [];
                $distCounts = [];
                $distPercentages = [];

                foreach ($categories as $cat) {
                    $cnt = (clone $baseQuery)->where('category_id', $cat->id)->count();
                    $distLabels[] = $cat->name;
                    $distCounts[] = $cnt;
                    $distPercentages[] = $totalCount > 0 ? (int) round(($cnt / $totalCount) * 100) : 0;
                }

                $categoryDistribution = [
                    'labels' => $distLabels,
                    'series' => $distPercentages,
                    'counts' => $distCounts,
                    'total' => $totalCount,
                ];
            }

            // 5. Jenis Layanan (Incident vs Service Request)
            $serviceTypeStats = [
                'incident' => (clone $baseQuery)->where('ticket_type', 'incident')->count(),
                'service_request' => (clone $baseQuery)->where('ticket_type', 'service_request')->count(),
            ];

            // 6. Daftar Tiket Terbaru
            $latest = (clone $baseQuery)->with('category')->latest()->take(5)->get();
            if ($latest->isNotEmpty()) {
                $recentTickets = $latest->map(function ($ticket) {
                    return [
                        'ticket_number' => $ticket->ticket_number,
                        'title' => $ticket->title,
                        'category' => $ticket->category?->name ?? 'Lainnya',
                        'priority' => ucfirst($ticket->priority ?? 'Sedang'),
                        'status' => match ($ticket->status) {
                            'open' => 'Open',
                            'in_progress', 'assigned' => 'Dalam Proses',
                            'pending' => 'Pending',
                            'resolved', 'closed' => 'Selesai',
                            default => ucfirst($ticket->status),
                        },
                    ];
                })->toArray();
            }
        } catch (\Throwable $e) {
            // Biarkan default kosong jika database belum termigrasi
        }

        $pageSettings = DashboardPage::index();
        $pageSettings['banner']['title'] = "Selamat Datang, {$firstName}! 👋";

        return inertia('Dashboard', [
            'pageSettings' => $pageSettings,
            'statistics' => $statistics,
            'trendChart' => $trendChart,
            'categoryDistribution' => $categoryDistribution,
            'slaRate' => $slaRate,
            'serviceTypeStats' => $serviceTypeStats,
            'recentTickets' => $recentTickets,
        ]);
    }
}
