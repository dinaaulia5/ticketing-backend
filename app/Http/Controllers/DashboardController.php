<?php

namespace App\Http\Controllers;

use App\Models\Asset\Asset;
use App\Models\Master\Category;
use App\Models\Ticket\Ticket;
use App\Supports\Pages\DashboardPage;
use Illuminate\Http\Request;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $userName = $request->user()?->name ?? 'Dina';
        $firstName = explode(' ', trim($userName))[0] ?? 'Dina';

        // Default mockup statistics matching the UI design
        $statistics = [
            'total_tickets' => 148,
            'total_trend' => '+12% dari minggu lalu',
            'open_tickets' => 36,
            'in_progress_tickets' => 52,
            'resolved_tickets' => 56,
            'resolved_trend' => '+18%',
            'overdue_sla' => 4,
            'overdue_trend' => '-33%',
        ];

        $trendChart = [
            'categories' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            'series' => [10, 16, 23, 18, 28, 20, 33],
        ];

        $categoryDistribution = [
            'labels' => ['Hardware', 'Software', 'Network', 'Account', 'Lainnya'],
            'series' => [32, 28, 18, 12, 10],
            'total' => 148,
        ];

        $slaRate = [
            'percentage' => 94,
            'target' => 90,
        ];

        $serviceTypeStats = [
            'incident' => 92,
            'service_request' => 56,
        ];

        $recentTickets = [
            [
                'ticket_number' => 'HD-0258',
                'title' => 'Laptop tidak bisa nyala',
                'category' => 'Hardware',
                'priority' => 'Tinggi',
                'status' => 'Open',
            ],
            [
                'ticket_number' => 'HD-0257',
                'title' => 'Request instalasi Adobe',
                'category' => 'Software',
                'priority' => 'Sedang',
                'status' => 'Dalam Proses',
            ],
            [
                'ticket_number' => 'HD-0256',
                'title' => 'Akses VPN tidak terhubung',
                'category' => 'Network',
                'priority' => 'Sedang',
                'status' => 'Dalam Proses',
            ],
            [
                'ticket_number' => 'HD-0255',
                'title' => 'Request akun email baru',
                'category' => 'Account',
                'priority' => 'Rendah',
                'status' => 'Selesai',
            ],
        ];

        // Attempt to fetch real database data if tables exist and populated
        try {
            $totalCount = Ticket::count();
            if ($totalCount > 0) {
                $statistics['total_tickets'] = $totalCount;
                $statistics['open_tickets'] = Ticket::where('status', 'open')->count();
                $statistics['in_progress_tickets'] = Ticket::whereIn('status', ['in_progress', 'assigned'])->count();
                $statistics['resolved_tickets'] = Ticket::whereIn('status', ['resolved', 'closed'])->count();

                // Service types
                $incidentCount = Ticket::where('ticket_type', 'incident')->count();
                $requestCount = Ticket::where('ticket_type', 'service_request')->count();
                if ($incidentCount > 0 || $requestCount > 0) {
                    $serviceTypeStats['incident'] = $incidentCount;
                    $serviceTypeStats['service_request'] = $requestCount;
                }

                // Recent tickets
                $latest = Ticket::with('category')->latest()->take(5)->get();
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
                                'resolved', 'closed' => 'Selesai',
                                default => ucfirst($ticket->status),
                            },
                        ];
                    })->toArray();
                }
            }
        } catch (\Throwable $e) {
            // Silently fall back to default mockup data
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
