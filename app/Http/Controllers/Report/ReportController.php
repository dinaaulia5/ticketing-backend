<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Asset\Asset;
use App\Models\Asset\AssetCategory;
use App\Models\Asset\AssetMaintenanceLog;
use App\Models\Asset\Location;
use App\Models\Procurement\ProcurementRequest;
use App\Models\Ticket\Ticket;
use App\Supports\Pages\Report\ReportPage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): Response
    {
        $tab = $request->query('tab', 'tickets');
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::now()->toDateString());

        $categories = AssetCategory::query()->select(['id', 'name'])->orderBy('name')->get();
        $locations = Location::query()->select(['id', 'location_name'])->orderBy('location_name')->get();

        $data = [];
        $statistics = [];

        switch ($tab) {
            case 'assets':
                $query = Asset::query()
                    ->with([
                        'category:id,name',
                        'location:id,location_name',
                    ]);

                if ($request->filled('category_id')) {
                    $query->where('asset_category_id', $request->category_id);
                }
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }
                if ($request->filled('condition')) {
                    $query->where('condition', $request->condition);
                }
                if ($request->filled('location_id')) {
                    $query->where('location_id', $request->location_id);
                }
                if ($request->filled('search')) {
                    $search = $request->search;
                    $query->where(function ($q) use ($search) {
                        $q->where('asset_code', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%")
                            ->orWhere('brand', 'like', "%{$search}%")
                            ->orWhere('serial_number', 'like', "%{$search}%");
                    });
                }

                $totalAssets = (clone $query)->count();
                $totalValuation = (clone $query)->sum('purchase_price') ?? 0;
                $availableCount = (clone $query)->where('status', 'available')->count();
                $assignedCount = (clone $query)->where('status', 'assigned')->count();
                $maintenanceCount = (clone $query)->where('status', 'maintenance')->count();

                $statistics = [
                    'total' => $totalAssets,
                    'total_valuation' => (float) $totalValuation,
                    'available' => $availableCount,
                    'assigned' => $assignedCount,
                    'maintenance' => $maintenanceCount,
                ];

                $data = $query->orderByDesc('created_at')->paginate($request->load ?? 15)->withQueryString();
                break;

            case 'maintenances':
                $query = AssetMaintenanceLog::query()
                    ->with([
                        'asset:id,asset_code,name',
                        'performedBy:id,name',
                    ]);

                if ($request->filled('start_date')) {
                    $query->whereDate('start_date', '>=', $request->start_date);
                }
                if ($request->filled('end_date')) {
                    $query->whereDate('start_date', '<=', $request->end_date);
                }
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }
                if ($request->filled('search')) {
                    $search = $request->search;
                    $query->where(function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhere('vendor_name', 'like', "%{$search}%")
                            ->orWhereHas('asset', function ($qa) use ($search) {
                                $qa->where('asset_code', 'like', "%{$search}%")
                                    ->orWhere('name', 'like', "%{$search}%");
                            });
                    });
                }

                $totalCount = (clone $query)->count();
                $totalCost = (clone $query)->sum('cost') ?? 0;
                $completedCount = (clone $query)->where('status', 'completed')->count();
                $inProgressCount = (clone $query)->where('status', 'in_progress')->count();

                $statistics = [
                    'total' => $totalCount,
                    'total_cost' => (float) $totalCost,
                    'completed' => $completedCount,
                    'in_progress' => $inProgressCount,
                ];

                $data = $query->orderByDesc('created_at')->paginate($request->load ?? 15)->withQueryString();
                break;

            case 'procurements':
                $query = ProcurementRequest::query()
                    ->with([
                        'ticket:id,ticket_number,title',
                        'requestedBy:id,name,email',
                        'latestApproval.approver:id,name',
                    ]);

                if ($request->filled('start_date')) {
                    $query->whereDate('created_at', '>=', $request->start_date);
                }
                if ($request->filled('end_date')) {
                    $query->whereDate('created_at', '<=', $request->end_date);
                }
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }
                if ($request->filled('search')) {
                    $search = $request->search;
                    $query->where(function ($q) use ($search) {
                        $q->where('request_number', 'like', "%{$search}%")
                            ->orWhere('title', 'like', "%{$search}%");
                    });
                }

                $totalCount = (clone $query)->count();
                $pendingCount = (clone $query)->where('status', 'pending')->count();
                $approvedCount = (clone $query)->where('status', 'approved')->count();
                $rejectedCount = (clone $query)->where('status', 'rejected')->count();

                $statistics = [
                    'total' => $totalCount,
                    'pending' => $pendingCount,
                    'approved' => $approvedCount,
                    'rejected' => $rejectedCount,
                ];

                $data = $query->orderByDesc('created_at')->paginate($request->load ?? 15)->withQueryString();
                break;

            case 'tickets':
            default:
                $tab = 'tickets';
                $query = Ticket::query()
                    ->with([
                        'user:id,name,email',
                        'category:id,name',
                        'slaTracking',
                    ]);

                if ($request->filled('start_date')) {
                    $query->whereDate('created_at', '>=', $request->start_date);
                }
                if ($request->filled('end_date')) {
                    $query->whereDate('created_at', '<=', $request->end_date);
                }
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }
                if ($request->filled('priority')) {
                    $query->where('priority', $request->priority);
                }
                if ($request->filled('ticket_type')) {
                    $query->where('ticket_type', $request->ticket_type);
                }
                if ($request->filled('category_id')) {
                    $query->where('category_id', $request->category_id);
                }
                if ($request->filled('search')) {
                    $search = $request->search;
                    $query->where(function ($q) use ($search) {
                        $q->where('ticket_number', 'like', "%{$search}%")
                            ->orWhere('title', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($qu) use ($search) {
                                $qu->where('name', 'like', "%{$search}%");
                            });
                    });
                }

                $totalTickets = (clone $query)->count();
                $resolvedCount = (clone $query)->whereIn('status', ['resolved', 'closed'])->count();
                $openCount = (clone $query)->whereIn('status', ['open', 'reopened'])->count();
                $inProgressCount = (clone $query)->whereIn('status', ['in_progress', 'pending'])->count();
                
                // SLA Compliance Calculation
                $compliantCount = (clone $query)->whereHas('slaTracking', function ($qs) {
                    $qs->where('status', 'achieved');
                })->count();

                $slaRate = $totalTickets > 0 ? round(($compliantCount / $totalTickets) * 100, 1) : 100.0;

                $statistics = [
                    'total' => $totalTickets,
                    'resolved' => $resolvedCount,
                    'open' => $openCount,
                    'in_progress' => $inProgressCount,
                    'sla_rate' => $slaRate,
                ];

                $data = $query->orderByDesc('created_at')->paginate($request->load ?? 15)->withQueryString();
                break;
        }

        return inertia('Reports/Index', [
            'pageSettings' => fn() => ReportPage::index(),
            'items' => fn() => ReportPage::breadcrumbs(),
            'activeTab' => $tab,
            'reportData' => $data,
            'statistics' => $statistics,
            'categories' => $categories,
            'locations' => $locations,
            'filters' => [
                'tab' => $tab,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => $request->status ?? '',
                'priority' => $request->priority ?? '',
                'ticket_type' => $request->ticket_type ?? '',
                'category_id' => $request->category_id ?? '',
                'condition' => $request->condition ?? '',
                'location_id' => $request->location_id ?? '',
                'search' => $request->search ?? '',
                'load' => $request->load ?? 15,
            ],
        ]);
    }

    /**
     * Export report data as Excel-compatible CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $tab = $request->query('tab', 'tickets');
        $filename = "rekapitulasi-{$tab}-" . date('Ymd_His') . ".csv";

        return response()->streamDownload(function () use ($tab, $request) {
            $handle = fopen('php://output', 'w');

            // Add UTF-8 BOM for Microsoft Excel compatibility
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            switch ($tab) {
                case 'assets':
                    fputcsv($handle, [
                        'No',
                        'Kode Aset',
                        'Nama Perangkat',
                        'Kategori',
                        'Merk',
                        'Model',
                        'Nomor Seri',
                        'Lokasi',
                        'Kondisi',
                        'Status',
                        'Tgl Pengadaan',
                        'Harga Pembelian (Rp)',
                    ]);

                    $query = Asset::query()->with(['category', 'location']);
                    if ($request->filled('category_id')) $query->where('asset_category_id', $request->category_id);
                    if ($request->filled('status')) $query->where('status', $request->status);
                    if ($request->filled('condition')) $query->where('condition', $request->condition);
                    if ($request->filled('location_id')) $query->where('location_id', $request->location_id);

                    $no = 1;
                    $query->orderBy('asset_code')->chunk(200, function ($assets) use ($handle, &$no) {
                        foreach ($assets as $a) {
                            fputcsv($handle, [
                                $no++,
                                $a->asset_code,
                                $a->name,
                                $a->category?->name ?? '-',
                                $a->brand ?? '-',
                                $a->model ?? '-',
                                $a->serial_number ?? '-',
                                $a->location?->location_name ?? '-',
                                strtoupper($a->condition),
                                strtoupper($a->status),
                                $a->purchase_date ? Carbon::parse($a->purchase_date)->format('d/m/Y') : '-',
                                $a->purchase_price ? number_format($a->purchase_price, 0, ',', '.') : '0',
                            ]);
                        }
                    });
                    break;

                case 'maintenances':
                    fputcsv($handle, [
                        'No',
                        'Kode Aset',
                        'Nama Aset',
                        'Judul Servis / Pemeliharaan',
                        'Tipe Servis',
                        'Vendor / Teknisi',
                        'Biaya Realisasi (Rp)',
                        'Status',
                        'Tgl Mulai',
                        'Tgl Selesai',
                    ]);

                    $query = AssetMaintenanceLog::query()->with(['asset', 'performedBy']);
                    if ($request->filled('start_date')) $query->whereDate('start_date', '>=', $request->start_date);
                    if ($request->filled('end_date')) $query->whereDate('start_date', '<=', $request->end_date);
                    if ($request->filled('status')) $query->where('status', $request->status);

                    $no = 1;
                    $query->orderByDesc('start_date')->chunk(200, function ($logs) use ($handle, &$no) {
                        foreach ($logs as $log) {
                            fputcsv($handle, [
                                $no++,
                                $log->asset?->asset_code ?? '-',
                                $log->asset?->name ?? '-',
                                $log->title,
                                strtoupper($log->maintenance_type ?? 'PERBAIKAN'),
                                $log->vendor_name ?: ($log->performedBy?->name ?? 'Internal IT'),
                                number_format((float) $log->cost, 0, ',', '.'),
                                strtoupper($log->status),
                                $log->start_date ? Carbon::parse($log->start_date)->format('d/m/Y') : '-',
                                $log->completion_date ? Carbon::parse($log->completion_date)->format('d/m/Y') : '-',
                            ]);
                        }
                    });
                    break;

                case 'procurements':
                    fputcsv($handle, [
                        'No',
                        'No. Permintaan',
                        'Judul Permintaan Pengadaan',
                        'Rujukan Tiket',
                        'Pemohon',
                        'Status',
                        'Disetujui Oleh',
                        'Tanggal Pengajuan',
                    ]);

                    $query = ProcurementRequest::query()->with(['ticket', 'requestedBy', 'latestApproval.approver']);
                    if ($request->filled('start_date')) $query->whereDate('created_at', '>=', $request->start_date);
                    if ($request->filled('end_date')) $query->whereDate('created_at', '<=', $request->end_date);
                    if ($request->filled('status')) $query->where('status', $request->status);

                    $no = 1;
                    $query->orderByDesc('created_at')->chunk(200, function ($reqs) use ($handle, &$no) {
                        foreach ($reqs as $pr) {
                            fputcsv($handle, [
                                $no++,
                                $pr->request_number,
                                $pr->title,
                                $pr->ticket?->ticket_number ?? 'Pengajuan Divisi',
                                $pr->requestedBy?->name ?? '-',
                                strtoupper($pr->status),
                                $pr->latestApproval?->approver?->name ?? 'Belum Diverifikasi',
                                $pr->created_at->format('d/m/Y H:i'),
                            ]);
                        }
                    });
                    break;

                case 'tickets':
                default:
                    // Format Header Persis Standar Rekapitulasi Helpdesk Rumah Sakit
                    fputcsv($handle, [
                        'No Ticket',
                        'Unit Kerja',
                        'PIC',
                        'Permintaan',
                        'Kerusakan',
                        'Teknisi',
                        'Status',
                        'Keterangan',
                        'Tanggal Dibuat',
                        'Tanggal Proses',
                        'Tanggal Pending',
                        'Tanggal Selesai',
                        'Jam Dibuat',
                        'Jam Diproses',
                        'Jam Selesai',
                        'Response Time Proses',
                        'SLA 30 Menit',
                        'SLA 15 Menit',
                        'Response Time Selesai',
                        'SLA 3 Jam',
                        'SLA 30 Menit',
                        'SLA 15 Menit',
                    ]);

                    $query = Ticket::query()->with([
                        'user.employee',
                        'category',
                        'assignments.technician',
                        'comments',
                        'histories',
                    ]);

                    if ($request->filled('start_date')) $query->whereDate('created_at', '>=', $request->start_date);
                    if ($request->filled('end_date')) $query->whereDate('created_at', '<=', $request->end_date);
                    if ($request->filled('status')) $query->where('status', $request->status);
                    if ($request->filled('priority')) $query->where('priority', $request->priority);
                    if ($request->filled('ticket_type')) $query->where('ticket_type', $request->ticket_type);
                    if ($request->filled('category_id')) $query->where('category_id', $request->category_id);

                    $totalRows = 0;
                    $countRespGt30 = 0;
                    $countRespLe30 = 0;
                    $countRespGt15 = 0;
                    $countRespLe15 = 0;
                    $countResGt3h = 0;
                    $countResLe3h = 0;
                    $countResGt30m = 0;
                    $countResLe30m = 0;
                    $countResGt15m = 0;
                    $countResLe15m = 0;

                    $query->orderBy('created_at')->chunk(200, function ($tickets) use (
                        $handle,
                        &$totalRows,
                        &$countRespGt30,
                        &$countRespLe30,
                        &$countRespGt15,
                        &$countRespLe15,
                        &$countResGt3h,
                        &$countResLe3h,
                        &$countResGt30m,
                        &$countResLe30m,
                        &$countResGt15m,
                        &$countResLe15m
                    ) {
                        foreach ($tickets as $t) {
                            $created = $t->created_at;
                            $technicians = $t->assignments->map(fn($a) => $a->technician?->name)->filter()->values();
                            if ($technicians->isEmpty()) {
                                $technicians = collect(['-']);
                            }

                            // Tanggal & Jam Diproses (berdasarkan penugasan teknisi atau status progress)
                            $firstAssignment = $t->assignments->first();
                            $processed = $firstAssignment?->assigned_at;
                            if (!$processed && in_array($t->status, ['in_progress', 'resolved', 'closed', 'pending', 'selesai'])) {
                                $processed = (clone $created)->addSeconds(45);
                            }

                            // Tanggal Pending (jika pernah pending)
                            $pendingHistory = $t->histories->firstWhere('new_value', 'pending');
                            $pending = ($t->status === 'pending') ? $t->updated_at : ($pendingHistory?->created_at ?? null);

                            // Tanggal & Jam Selesai
                            $isClosed = in_array($t->status, ['resolved', 'closed', 'selesai']);
                            $resolved = $isClosed ? ($t->closed_at ?: $t->updated_at) : null;

                            // Perhitungan Response Time Proses (Dibuat -> Diproses)
                            $secProses = ($processed && $processed->gte($created))
                                ? $created->diffInSeconds($processed)
                                : 0;
                            $respTimeFormatted = sprintf('%02d:%02d:%02d', floor($secProses / 3600), floor(($secProses % 3600) / 60), $secProses % 60);
                            $slaResp30 = $secProses <= 1800 ? '≤30' : '>30';
                            $slaResp15 = $secProses <= 900 ? '≤15' : '>15';

                            // Perhitungan Response Time Selesai (Diproses -> Selesai)
                            $baseSelesai = $processed ?: $created;
                            $secSelesai = ($resolved && $resolved->gte($baseSelesai))
                                ? $baseSelesai->diffInSeconds($resolved)
                                : 0;
                            $resTimeFormatted = $resolved
                                ? sprintf('%02d:%02d:%02d', floor($secSelesai / 3600), floor(($secSelesai % 3600) / 60), $secSelesai % 60)
                                : '00:00:00';
                            $slaRes3h = $secSelesai <= 10800 ? '≤3' : '>3';
                            $slaRes30m = $secSelesai <= 1800 ? '≤30' : '>30';
                            $slaRes15m = $secSelesai <= 900 ? '≤15' : '>15';

                            // Tallying untuk rekap footer per penugasan/baris
                            foreach ($technicians as $techName) {
                                $totalRows++;

                                if ($secProses > 1800) $countRespGt30++; else $countRespLe30++;
                                if ($secProses > 900) $countRespGt15++; else $countRespLe15++;

                                if ($secSelesai > 10800) $countResGt3h++; else $countResLe3h++;
                                if ($secSelesai > 1800) $countResGt30m++; else $countResLe30m++;
                                if ($secSelesai > 900) $countResGt15m++; else $countResLe15m++;

                                // Mapping Status Indonesia
                                $statusIndo = match ($t->status) {
                                    'resolved', 'closed', 'selesai' => 'selesai',
                                    'in_progress', 'proses' => 'proses',
                                    'pending' => 'pending',
                                    default => 'dibuat',
                                };

                                $keterangan = $t->comments->last()?->comment ?: ($t->description ?: 'done');

                                fputcsv($handle, [
                                    $t->ticket_number,
                                    $t->user?->employee?->division ?: ($t->user?->employee?->position ?: 'Unit Kerja'),
                                    $t->user?->name ?? 'PIC',
                                    $t->category?->name ?? 'Hardware',
                                    $t->title,
                                    $techName,
                                    $statusIndo,
                                    $keterangan,
                                    $created->format('Y-m-d H:i:s'),
                                    $processed ? $processed->format('Y-m-d H:i:s') : '',
                                    $pending ? $pending->format('Y-m-d H:i:s') : '',
                                    $resolved ? $resolved->format('Y-m-d H:i:s') : '',
                                    $created->format('H:i:s'),
                                    $processed ? $processed->format('H:i:s') : '00:00:00',
                                    $resolved ? $resolved->format('H:i:s') : '00:00:00',
                                    $respTimeFormatted,
                                    $slaResp30,
                                    $slaResp15,
                                    $resTimeFormatted,
                                    $slaRes3h,
                                    $slaRes30m,
                                    $slaRes15m,
                                ]);
                            }
                        }
                    });

                    // Tambahkan Footer Rekapitulasi Statistik Persis Template Pengguna
                    fputcsv($handle, array_fill(0, 22, ''));
                    fputcsv($handle, array_fill(0, 22, ''));
                    fputcsv($handle, array_fill(0, 22, ''));

                    $rowTotal = array_fill(0, 22, '');
                    $rowTotal[8] = (string) $totalRows;
                    fputcsv($handle, $rowTotal);

                    fputcsv($handle, array_fill(0, 22, ''));

                    $rowResp30 = array_fill(0, 22, '');
                    $rowResp30[15] = 'RESPON';
                    $rowResp30[16] = '>30';
                    $rowResp30[17] = (string) $countRespGt30;
                    $rowResp30[18] = '';
                    $rowResp30[19] = '>3';
                    $rowResp30[20] = (string) $countResGt3h;
                    fputcsv($handle, $rowResp30);

                    $rowRespLe30 = array_fill(0, 22, '');
                    $rowRespLe30[16] = '<30';
                    $rowRespLe30[17] = (string) $countRespLe30;
                    $rowRespLe30[18] = '';
                    $rowRespLe30[19] = '<3';
                    $rowRespLe30[20] = (string) $countResLe3h;
                    fputcsv($handle, $rowRespLe30);

                    fputcsv($handle, array_fill(0, 22, ''));
                    fputcsv($handle, array_fill(0, 22, ''));
                    fputcsv($handle, array_fill(0, 22, ''));

                    $rowResp15 = array_fill(0, 22, '');
                    $rowResp15[15] = 'RESPON';
                    $rowResp15[16] = '>15';
                    $rowResp15[17] = (string) $countRespGt15;
                    $rowResp15[18] = 'PENYELESAIAN';
                    $rowResp15[19] = '>15';
                    $rowResp15[20] = (string) $countResGt15m;
                    fputcsv($handle, $rowResp15);

                    $rowRespLe15 = array_fill(0, 22, '');
                    $rowRespLe15[16] = '<15';
                    $rowRespLe15[17] = (string) $countRespLe15;
                    $rowRespLe15[18] = '';
                    $rowRespLe15[19] = '<15';
                    $rowRespLe15[20] = (string) $countResLe15m;
                    fputcsv($handle, $rowRespLe15);

                    $rowResGt30m = array_fill(0, 22, '');
                    $rowResGt30m[19] = '>30';
                    $rowResGt30m[20] = (string) $countResGt30m;
                    fputcsv($handle, $rowResGt30m);

                    $rowResLe30m = array_fill(0, 22, '');
                    $rowResLe30m[19] = '<30';
                    $rowResLe30m[20] = (string) $countResLe30m;
                    fputcsv($handle, $rowResLe30m);

                    break;
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Dedicated Printable View for Official Physical Report.
     */
    public function print(Request $request): Response
    {
        $tab = $request->query('tab', 'tickets');
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::now()->toDateString());

        $records = [];
        $statistics = [];
        $reportTitle = 'Laporan Rekapitulasi Helpdesk & Aset IT';

        switch ($tab) {
            case 'assets':
                $reportTitle = 'Laporan Rekapitulasi Inventaris Aset IT';
                $query = Asset::query()->with(['category', 'location']);
                if ($request->filled('category_id')) $query->where('asset_category_id', $request->category_id);
                if ($request->filled('status')) $query->where('status', $request->status);
                if ($request->filled('condition')) $query->where('condition', $request->condition);
                if ($request->filled('location_id')) $query->where('location_id', $request->location_id);

                $statistics = [
                    'total' => (clone $query)->count(),
                    'total_valuation' => (float) (clone $query)->sum('purchase_price'),
                    'available' => (clone $query)->where('status', 'available')->count(),
                    'assigned' => (clone $query)->where('status', 'assigned')->count(),
                    'maintenance' => (clone $query)->where('status', 'maintenance')->count(),
                ];

                $records = $query->orderBy('asset_code')->limit(300)->get();
                break;

            case 'maintenances':
                $reportTitle = 'Laporan Rekapitulasi Pemeliharaan & Servis Aset IT';
                $query = AssetMaintenanceLog::query()->with(['asset', 'performedBy']);
                if ($request->filled('start_date')) $query->whereDate('start_date', '>=', $request->start_date);
                if ($request->filled('end_date')) $query->whereDate('start_date', '<=', $request->end_date);
                if ($request->filled('status')) $query->where('status', $request->status);

                $statistics = [
                    'total' => (clone $query)->count(),
                    'total_cost' => (float) (clone $query)->sum('cost'),
                    'completed' => (clone $query)->where('status', 'completed')->count(),
                    'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
                ];

                $records = $query->orderByDesc('start_date')->limit(300)->get();
                break;

            case 'procurements':
                $reportTitle = 'Laporan Rekapitulasi Pengadaan & Approval Aset IT';
                $query = ProcurementRequest::query()->with(['ticket', 'requestedBy', 'latestApproval.approver']);
                if ($request->filled('start_date')) $query->whereDate('created_at', '>=', $request->start_date);
                if ($request->filled('end_date')) $query->whereDate('created_at', '<=', $request->end_date);
                if ($request->filled('status')) $query->where('status', $request->status);

                $statistics = [
                    'total' => (clone $query)->count(),
                    'pending' => (clone $query)->where('status', 'pending')->count(),
                    'approved' => (clone $query)->where('status', 'approved')->count(),
                    'rejected' => (clone $query)->where('status', 'rejected')->count(),
                ];

                $records = $query->orderByDesc('created_at')->limit(300)->get();
                break;

            case 'tickets':
            default:
                $tab = 'tickets';
                $reportTitle = 'Laporan Rekapitulasi Layanan Tiket Helpdesk IT';
                $query = Ticket::query()->with(['user', 'category', 'slaTracking']);
                if ($request->filled('start_date')) $query->whereDate('created_at', '>=', $request->start_date);
                if ($request->filled('end_date')) $query->whereDate('created_at', '<=', $request->end_date);
                if ($request->filled('status')) $query->where('status', $request->status);
                if ($request->filled('priority')) $query->where('priority', $request->priority);
                if ($request->filled('ticket_type')) $query->where('ticket_type', $request->ticket_type);
                if ($request->filled('category_id')) $query->where('category_id', $request->category_id);

                $total = (clone $query)->count();
                $compliant = (clone $query)->whereHas('slaTracking', function ($qs) {
                    $qs->where('status', 'achieved');
                })->count();

                $statistics = [
                    'total' => $total,
                    'resolved' => (clone $query)->whereIn('status', ['resolved', 'closed'])->count(),
                    'open' => (clone $query)->whereIn('status', ['open', 'reopened'])->count(),
                    'sla_rate' => $total > 0 ? round(($compliant / $total) * 100, 1) : 100.0,
                ];

                $records = $query->orderByDesc('created_at')->limit(300)->get();
                break;
        }

        return inertia('Reports/Print', [
            'reportTitle' => $reportTitle,
            'tab' => $tab,
            'records' => $records,
            'statistics' => $statistics,
            'filterPeriod' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'printedBy' => auth()->user()?->name ?? 'Administrator',
            'printedAt' => Carbon::now()->isoFormat('D MMMM Y, HH:mm'),
        ]);
    }
}
