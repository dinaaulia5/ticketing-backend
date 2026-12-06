<?php

namespace Database\Seeders;

use App\Models\Asset\Asset;
use App\Models\Asset\AssetCategory;
use App\Models\Asset\Location;
use App\Models\Employee;
use App\Models\Master\Category;
use App\Models\Master\Subsystem;
use App\Models\Ticket\SlaPolicy;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketAsset;
use App\Models\Ticket\TicketAssignment;
use App\Models\Ticket\TicketComment;
use App\Models\Ticket\TicketHistory;
use App\Models\Ticket\TicketSlaTracking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class HelpdeskSampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // =========================================================================
        // 1. DATA PEGAWAI & PENGGUNA (USERS & EMPLOYEES)
        // =========================================================================
        
        // Teknisi IT
        $empTeknisi = Employee::firstOrCreate(
            ['auth_id' => 101],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Indra Gunawan, S.Kom',
                'nup' => 51018,
                'division' => 'Divisi Teknologi Informasi',
                'position' => 'Senior IT Support Specialist',
                'departement_code' => 'IT',
                'phone' => '081234567890',
                'employee_status' => 'active',
            ]
        );

        $userTeknisi = User::firstOrCreate(
            ['email' => 'indra.it@company.id'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Indra Gunawan, S.Kom',
                'password' => Hash::make('password'),
                'employee_id' => $empTeknisi->id,
            ]
        );

        // Pelapor Utama (Dina)
        $userDina = User::where('email', 'dinakayla29@gmail.com')->first();
        if (!$userDina) {
            $empDina = Employee::firstOrCreate(
                ['auth_id' => 100],
                [
                    'id' => (string) Str::uuid(),
                    'name' => 'Dina Nur Auliana',
                    'nup' => 51017,
                    'division' => 'Human Capital dan Teknologi Informasi',
                    'position' => 'Staf Sistem Sentralisasi Keuangan',
                    'departement_code' => 'HCTI',
                    'phone' => '083107274211',
                    'employee_status' => 'active',
                ]
            );

            $userDina = User::create([
                'id' => (string) Str::uuid(),
                'name' => 'Dina Nur Auliana',
                'email' => 'dinakayla29@gmail.com',
                'password' => Hash::make('password'),
                'employee_id' => $empDina->id,
            ]);
        }

        // Pelapor 2 (Ahmad Fauzi - Keuangan)
        $empAhmad = Employee::firstOrCreate(
            ['auth_id' => 102],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Ahmad Fauzi, S.E.',
                'nup' => 51019,
                'division' => 'Divisi Keuangan dan Akuntansi',
                'position' => 'Staf Rekonsiliasi Kas',
                'departement_code' => 'FIN',
                'phone' => '082298469495',
                'employee_status' => 'active',
            ]
        );

        $userAhmad = User::firstOrCreate(
            ['email' => '411253006@mahasiswa.undira.ac.id'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Ahmad Fauzi, S.E.',
                'password' => Hash::make('password'),
                'employee_id' => $empAhmad->id,
            ]
        );

        // Pelapor 3 (Siti Rahmawati - Pelayanan)
        $empSiti = Employee::firstOrCreate(
            ['auth_id' => 103],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Siti Rahmawati, A.Md.',
                'nup' => 51020,
                'division' => 'Divisi Pelayanan & Operasional',
                'position' => 'Customer Care Supervisor',
                'departement_code' => 'OPS',
                'phone' => '081377889900',
                'employee_status' => 'active',
            ]
        );

        $userSiti = User::firstOrCreate(
            ['email' => 'siti.rahmawati@company.id'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Siti Rahmawati, A.Md.',
                'password' => Hash::make('password'),
                'employee_id' => $empSiti->id,
            ]
        );

        // =========================================================================
        // 2. MASTER KATEGORI TIKET & SUBSYSTEM (3 KATEGORI UTAMA)
        // =========================================================================
        
        // Kategori 1: Hardware
        $catHardware = Category::firstOrCreate(
            ['code' => 'CAT-HW'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Hardware',
                'description' => 'Kendala pada perangkat keras fisik (Komputer, Laptop, Printer, Monitor, dsb.)',
            ]
        );

        $subPc = Subsystem::firstOrCreate(
            ['code' => 'SUB-PC', 'category_id' => $catHardware->id],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Komputer & PC Desktop',
                'description' => 'Unit CPU, Power Supply, RAM, Motherboard, dan Monitor PC.',
            ]
        );

        $subLaptop = Subsystem::firstOrCreate(
            ['code' => 'SUB-LAPTOP', 'category_id' => $catHardware->id],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Laptop & Notebook',
                'description' => 'Perangkat laptop kerja karyawan, keyboard, baterai, dan charger adaptor.',
            ]
        );

        $subPrinter = Subsystem::firstOrCreate(
            ['code' => 'SUB-PRINT', 'category_id' => $catHardware->id],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Printer & Scanner',
                'description' => 'Perangkat cetak dokumen, scan, kabel USB printer, dan tinta cartridge.',
            ]
        );

        // Kategori 2: Jaringan & Konektivitas
        $catNetwork = Category::firstOrCreate(
            ['code' => 'CAT-NET'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Jaringan',
                'description' => 'Gangguan konektivitas internet, Wi-Fi kantor, kabel LAN, dan switch hub.',
            ]
        );

        $subWifi = Subsystem::firstOrCreate(
            ['code' => 'SUB-WIFI', 'category_id' => $catNetwork->id],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Koneksi Wi-Fi & Access Point',
                'description' => 'SSID nirkabel kantor, autentikasi Wi-Fi, dan coverage sinyal.',
            ]
        );

        $subLan = Subsystem::firstOrCreate(
            ['code' => 'SUB-LAN', 'category_id' => $catNetwork->id],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Kabel LAN & Switch Port',
                'description' => 'Koneksi kabel UTP/RJ45, port switch jaringan, dan IP Address conflict.',
            ]
        );

        // Kategori 3: Software & Sistem Aplikasi
        $catSoftware = Category::firstOrCreate(
            ['code' => 'CAT-SOFT'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Software & Aplikasi',
                'description' => 'Permasalahan pada aplikasi kerja internal, sistem informasi, OS, dan lisensi.',
            ]
        );

        $subErp = Subsystem::firstOrCreate(
            ['code' => 'SUB-ERP', 'category_id' => $catSoftware->id],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Sistem Informasi Manajemen (ERP/SIM)',
                'description' => 'Aplikasi inti operasional, database transaksi, dan portal layanan.',
            ]
        );

        $subOffice = Subsystem::firstOrCreate(
            ['code' => 'SUB-OFFICE', 'category_id' => $catSoftware->id],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Office Suite & Email',
                'description' => 'Microsoft 365, aplikasi email kantor, spreadsheet, dan dokumen.',
            ]
        );

        // =========================================================================
        // 3. MASTER LOKASI & KATEGORI ASET IT
        // =========================================================================

        // Lokasi
        $locServer = Location::firstOrCreate(
            ['code' => 'LOC-SRV'],
            [
                'id' => (string) Str::uuid(),
                'location_name' => 'Ruang Server & Pusat Data',
                'building' => 'Gedung Utama',
                'floor' => 'Lantai 2',
                'room' => 'R. 201 (Server)',
                'description' => 'Pusat rack server, switch core, router, dan UPS backup.',
            ]
        );

        $locFin = Location::firstOrCreate(
            ['code' => 'LOC-FIN'],
            [
                'id' => (string) Str::uuid(),
                'location_name' => 'Divisi Keuangan & Akuntansi',
                'building' => 'Gedung Utama',
                'floor' => 'Lantai 3',
                'room' => 'R. 305 (Keuangan)',
                'description' => 'Area kerja staf pembukuan, kasir, dan verifikasi keuangan.',
            ]
        );

        $locOps = Location::firstOrCreate(
            ['code' => 'LOC-OPS'],
            [
                'id' => (string) Str::uuid(),
                'location_name' => 'Divisi Pelayanan & Operasional',
                'building' => 'Gedung Pelayanan',
                'floor' => 'Lantai 1',
                'room' => 'Front Office Pelayanan',
                'description' => 'Meja loket pelayanan publik dan customer care.',
            ]
        );

        // Kategori Aset
        $astCatLaptop = AssetCategory::firstOrCreate(
            ['code' => 'AST-LAP'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Laptop / Notebook',
                'description' => 'Perangkat komputer portabel untuk mobilitas kerja.',
            ]
        );

        $astCatPc = AssetCategory::firstOrCreate(
            ['code' => 'AST-PC'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Komputer PC Desktop',
                'description' => 'Workstation desktop untuk komputasi operasional harian.',
            ]
        );

        $astCatPrinter = AssetCategory::firstOrCreate(
            ['code' => 'AST-PRN'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Perangkat Cetak & Scan',
                'description' => 'Printer inkjet, laserjet, dan scanner dokumen.',
            ]
        );

        $astCatNet = AssetCategory::firstOrCreate(
            ['code' => 'AST-NET'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Perangkat Jaringan',
                'description' => 'Switch, Router, Access Point Wi-Fi, dan Firewall.',
            ]
        );

        // =========================================================================
        // 4. DATA ASET IT DUMMY (MINIMAL 5 UNIT REALISTIS)
        // =========================================================================

        $assetLaptop = Asset::firstOrCreate(
            ['asset_code' => 'AST-2026-001'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'ThinkPad E14 Gen 4 Intel',
                'asset_category_id' => $astCatLaptop->id,
                'brand' => 'Lenovo',
                'model' => 'ThinkPad E14 Gen 4',
                'serial_number' => 'PF4X98721',
                'processor' => 'Intel Core i7-1255U',
                'ram' => '16 GB DDR4',
                'storage' => '512 GB NVMe SSD',
                'os' => 'Windows 11 Pro 64-bit',
                'ip_address' => '192.168.10.45',
                'mac_address' => '54:E1:AD:12:34:56',
                'location_id' => $locFin->id,
                'purchase_date' => '2024-03-15',
                'purchase_price' => 14500000,
                'warranty_expiry' => '2027-03-15',
                'condition' => 'good',
                'status' => 'assigned',
                'notes' => 'Digunakan oleh Staf Sentralisasi Keuangan (Dina Nur Auliana)',
            ]
        );

        $assetPc = Asset::firstOrCreate(
            ['asset_code' => 'AST-2026-002'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Dell OptiPlex 7090 Tower',
                'asset_category_id' => $astCatPc->id,
                'brand' => 'Dell',
                'model' => 'OptiPlex 7090 Tower',
                'serial_number' => 'DL7090X882',
                'processor' => 'Intel Core i5-11500',
                'ram' => '16 GB DDR4',
                'storage' => '512 GB SSD + 1 TB HDD',
                'os' => 'Windows 11 Pro',
                'ip_address' => '192.168.10.22',
                'mac_address' => 'A4:BB:6D:88:99:11',
                'location_id' => $locFin->id,
                'purchase_date' => '2023-08-10',
                'purchase_price' => 12800000,
                'warranty_expiry' => '2026-08-10',
                'condition' => 'good',
                'status' => 'assigned',
                'notes' => 'PC Kerja Divisi Keuangan (Ahmad Fauzi)',
            ]
        );

        $assetPrinter = Asset::firstOrCreate(
            ['asset_code' => 'AST-2026-003'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Epson EcoTank L3210 All-in-One',
                'asset_category_id' => $astCatPrinter->id,
                'brand' => 'Epson',
                'model' => 'L3210',
                'serial_number' => 'EP3210J9812',
                'processor' => '-',
                'ram' => '-',
                'storage' => '-',
                'os' => 'Printer Firmware v1.2',
                'ip_address' => '-',
                'mac_address' => '-',
                'location_id' => $locFin->id,
                'purchase_date' => '2023-11-20',
                'purchase_price' => 2450000,
                'warranty_expiry' => '2025-11-20',
                'condition' => 'fair',
                'status' => 'assigned',
                'notes' => 'Printer bersama Divisi Keuangan',
            ]
        );

        $assetSwitch = Asset::firstOrCreate(
            ['asset_code' => 'AST-2026-004'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Cisco Catalyst 2960-X 24 Port Gigabit',
                'asset_category_id' => $astCatNet->id,
                'brand' => 'Cisco',
                'model' => 'WS-C2960X-24TD-L',
                'serial_number' => 'FCW2048C012',
                'processor' => 'APM86392 600MHz',
                'ram' => '512 MB',
                'storage' => '128 MB Flash',
                'os' => 'Cisco IOS 15.2',
                'ip_address' => '192.168.1.2',
                'mac_address' => '00:27:0D:33:44:55',
                'location_id' => $locServer->id,
                'purchase_date' => '2022-05-18',
                'purchase_price' => 21000000,
                'warranty_expiry' => '2027-05-18',
                'condition' => 'good',
                'status' => 'available',
                'notes' => 'Unit cadangan siap pakai di Ruang Server',
            ]
        );

        $assetAp = Asset::firstOrCreate(
            ['asset_code' => 'AST-2026-005'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'UniFi Access Point U6-Pro Wi-Fi 6',
                'asset_category_id' => $astCatNet->id,
                'brand' => 'Ubiquiti',
                'model' => 'U6-Pro',
                'serial_number' => 'UBNT6PRO8831',
                'processor' => 'Dual-Core Cortex-A53',
                'ram' => '512 MB',
                'storage' => '64 MB Flash',
                'os' => 'UniFi OS v6.5',
                'ip_address' => '192.168.1.55',
                'mac_address' => '70:A7:41:88:99:AA',
                'location_id' => $locOps->id,
                'purchase_date' => '2024-01-12',
                'purchase_price' => 3200000,
                'warranty_expiry' => '2026-01-12',
                'condition' => 'good',
                'status' => 'assigned',
                'notes' => 'Access Point area loket pelayanan publik',
            ]
        );

        // =========================================================================
        // 5. KEBIJAKAN SLA (SLA POLICIES)
        // =========================================================================
        
        $slaCritical = SlaPolicy::firstOrCreate(
            ['priority' => 'critical'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'SLA Prioritas Kritis (Critical)',
                'description' => 'Target Respon 15 Menit, Penyelesaian 2 Jam',
                'response_time' => 15,
                'resolution_time' => 120,
                'is_active' => true,
            ]
        );

        $slaHigh = SlaPolicy::firstOrCreate(
            ['priority' => 'high'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'SLA Prioritas Tinggi (High)',
                'description' => 'Target Respon 30 Menit, Penyelesaian 4 Jam',
                'response_time' => 30,
                'resolution_time' => 240,
                'is_active' => true,
            ]
        );

        $slaMedium = SlaPolicy::firstOrCreate(
            ['priority' => 'medium'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'SLA Prioritas Sedang (Medium)',
                'description' => 'Target Respon 60 Menit, Penyelesaian 8 Jam',
                'response_time' => 60,
                'resolution_time' => 480,
                'is_active' => true,
            ]
        );

        $slaLow = SlaPolicy::firstOrCreate(
            ['priority' => 'low'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'SLA Prioritas Rendah (Low)',
                'description' => 'Target Respon 2 Jam, Penyelesaian 24 Jam',
                'response_time' => 120,
                'resolution_time' => 1440,
                'is_active' => true,
            ]
        );

        // =========================================================================
        // 6. DATA TIKET HELPDESK DUMMY (MINIMAL 4 KASUS REALISTIS & VARIATIF)
        // =========================================================================

        // TIKET 1: Hardware - Printer Kertas Macet & Lampu Merah (In Progress)
        $tglTiket1 = Carbon::now()->subHours(2);
        $ticket1 = Ticket::updateOrCreate(
            ['ticket_number' => 'TCK-' . date('Ymd') . '-000101'],
            [
                'id' => (string) Str::uuid(),
                'user_id' => $userDina->id,
                'created_by' => $userDina->id,
                'ticket_type' => 'incident',
                'category_id' => $catHardware->id,
                'subsystem_id' => $subPrinter->id,
                'title' => 'Printer Epson L3210 Kertas Macet & Lampu Indikator Kedip Merah',
                'description' => 'Printer di meja keuangan tidak bisa menarik kertas (paper jam) dan lampu tinta menyala kedip-kedip merah. Dokumen laporan penting belum dapat dicetak.',
                'impact' => 'medium',
                'urgency' => 'high',
                'priority' => 'high',
                'status' => 'in_progress',
                'source' => 'web',
                'created_at' => $tglTiket1,
                'updated_at' => Carbon::now()->subMinutes(30),
            ]
        );

        // Relasi Aset Tiket 1
        TicketAsset::firstOrCreate(
            ['ticket_id' => $ticket1->id, 'asset_id' => $assetPrinter->id],
            [
                'id' => (string) Str::uuid(),
                'relation_type' => 'affected',
                'notes' => 'Perangkat printer mengalami roller macet dan sensor tinta error.',
            ]
        );

        // Penugasan Teknisi Tiket 1
        TicketAssignment::firstOrCreate(
            ['ticket_id' => $ticket1->id, 'technician_id' => $userTeknisi->id],
            [
                'id' => (string) Str::uuid(),
                'assigned_by' => $userDina->id,
                'assignment_role' => 'lead',
                'assigned_at' => $tglTiket1->copy()->addMinutes(12),
                'notes' => 'Ditugaskan ke Indra Gunawan untuk servis di tempat (on-site).',
            ]
        );

        // Tracking SLA Tiket 1
        TicketSlaTracking::updateOrCreate(
            ['ticket_id' => $ticket1->id],
            [
                'id' => (string) Str::uuid(),
                'sla_policy_id' => $slaHigh->id,
                'start_time' => $tglTiket1,
                'due_time' => $tglTiket1->copy()->addHours(4),
                'status' => 'running',
            ]
        );

        // Komentar Tiket 1
        TicketComment::firstOrCreate(
            ['ticket_id' => $ticket1->id, 'comment' => 'Sedang dilakukan pembersihan roller penarik kertas dan pengecekan sensor mekanik oleh tim IT.'],
            [
                'id' => (string) Str::uuid(),
                'user_id' => $userTeknisi->id,
                'is_internal' => false,
            ]
        );

        TicketHistory::create([
            'id' => (string) Str::uuid(),
            'ticket_id' => $ticket1->id,
            'user_id' => $userTeknisi->id,
            'activity' => 'status_changed',
            'field' => 'status',
            'old_value' => 'open',
            'new_value' => 'in_progress',
            'description' => 'Status tiket diperbarui menjadi Dalam Penanganan.',
        ]);

        // TIKET 2: Jaringan - Wi-Fi Area Pelayanan Drop (Open)
        $tglTiket2 = Carbon::now()->subMinutes(25);
        $ticket2 = Ticket::updateOrCreate(
            ['ticket_number' => 'TCK-' . date('Ymd') . '-000102'],
            [
                'id' => (string) Str::uuid(),
                'user_id' => $userSiti->id,
                'created_by' => $userSiti->id,
                'ticket_type' => 'incident',
                'category_id' => $catNetwork->id,
                'subsystem_id' => $subWifi->id,
                'title' => 'Sinyal Wi-Fi Divisi Pelayanan Drop & Sering Putus Koneksi',
                'description' => 'Perangkat komputer di loket pelayanan sering disconnect dari jaringan Wi-Fi kantor, kecepatan koneksi drop sehingga penginputan berkas lambat.',
                'impact' => 'high',
                'urgency' => 'critical',
                'priority' => 'critical',
                'status' => 'open',
                'source' => 'whatsapp',
                'created_at' => $tglTiket2,
                'updated_at' => $tglTiket2,
            ]
        );

        // Relasi Aset Tiket 2
        TicketAsset::firstOrCreate(
            ['ticket_id' => $ticket2->id, 'asset_id' => $assetAp->id],
            [
                'id' => (string) Str::uuid(),
                'relation_type' => 'affected',
                'notes' => 'Access Point UniFi U6-Pro diduga overload atau ada interferensi sinyal.',
            ]
        );

        // Tracking SLA Tiket 2
        TicketSlaTracking::updateOrCreate(
            ['ticket_id' => $ticket2->id],
            [
                'id' => (string) Str::uuid(),
                'sla_policy_id' => $slaCritical->id,
                'start_time' => $tglTiket2,
                'due_time' => $tglTiket2->copy()->addHours(2),
                'status' => 'running',
            ]
        );

        // TIKET 3: Software - Sesi Login Aplikasi ERP Timeout (Resolved)
        $tglTiket3 = Carbon::now()->subDays(1)->setHour(9)->setMinute(15);
        $tglSelesai3 = $tglTiket3->copy()->addMinutes(45);
        $ticket3 = Ticket::updateOrCreate(
            ['ticket_number' => 'TCK-' . $tglTiket3->format('Ymd') . '-000103'],
            [
                'id' => (string) Str::uuid(),
                'user_id' => $userAhmad->id,
                'created_by' => $userAhmad->id,
                'ticket_type' => 'incident',
                'category_id' => $catSoftware->id,
                'subsystem_id' => $subErp->id,
                'title' => 'Aplikasi ERP Keuangan Mengalami Eror Session Timeout saat Rekonsiliasi',
                'description' => 'Saat membuka menu rekonsiliasi kas di aplikasi ERP, sistem menampilkan pesan Session Expired padahal baru beberapa detik login.',
                'impact' => 'medium',
                'urgency' => 'medium',
                'priority' => 'medium',
                'status' => 'resolved',
                'source' => 'web',
                'created_at' => $tglTiket3,
                'updated_at' => $tglSelesai3,
                'closed_at' => $tglSelesai3,
            ]
        );

        // Relasi Aset Tiket 3
        TicketAsset::firstOrCreate(
            ['ticket_id' => $ticket3->id, 'asset_id' => $assetPc->id],
            [
                'id' => (string) Str::uuid(),
                'relation_type' => 'affected',
                'notes' => 'PC kerja digunakan untuk akses aplikasi ERP Keuangan.',
            ]
        );

        TicketAssignment::firstOrCreate(
            ['ticket_id' => $ticket3->id, 'technician_id' => $userTeknisi->id],
            [
                'id' => (string) Str::uuid(),
                'assigned_by' => $userTeknisi->id,
                'assignment_role' => 'lead',
                'assigned_at' => $tglTiket3->copy()->addMinutes(5),
            ]
        );

        TicketSlaTracking::updateOrCreate(
            ['ticket_id' => $ticket3->id],
            [
                'id' => (string) Str::uuid(),
                'sla_policy_id' => $slaMedium->id,
                'start_time' => $tglTiket3,
                'due_time' => $tglTiket3->copy()->addHours(8),
                'resolved_time' => $tglSelesai3,
                'status' => 'achieved',
            ]
        );

        TicketComment::firstOrCreate(
            ['ticket_id' => $ticket3->id, 'comment' => 'Session cookie di server web telah di-refresh dan service redis di-restart. User sudah berhasil login dan transaksi normal kembali.'],
            [
                'id' => (string) Str::uuid(),
                'user_id' => $userTeknisi->id,
                'is_internal' => false,
            ]
        );

        // TIKET 4: Service Request - Instalasi Software Analisis Data (Closed)
        $tglTiket4 = Carbon::now()->subDays(2)->setHour(13)->setMinute(30);
        $tglSelesai4 = $tglTiket4->copy()->addHours(1)->addMinutes(15);
        $ticket4 = Ticket::updateOrCreate(
            ['ticket_number' => 'TCK-' . $tglTiket4->format('Ymd') . '-000104'],
            [
                'id' => (string) Str::uuid(),
                'user_id' => $userDina->id,
                'created_by' => $userDina->id,
                'ticket_type' => 'service_request',
                'category_id' => $catSoftware->id,
                'subsystem_id' => $subOffice->id,
                'title' => 'Permintaan Instalasi Software Analisis Data & Konfigurasi Printer Jaringan',
                'description' => 'Mohon bantuan tim IT untuk melakukan instalasi software pengolah data statistik dan menghubungkan laptop ke printer sharing divisi.',
                'impact' => 'low',
                'urgency' => 'low',
                'priority' => 'low',
                'status' => 'closed',
                'source' => 'web',
                'created_at' => $tglTiket4,
                'updated_at' => $tglSelesai4,
                'closed_at' => $tglSelesai4,
            ]
        );

        TicketAsset::firstOrCreate(
            ['ticket_id' => $ticket4->id, 'asset_id' => $assetLaptop->id],
            [
                'id' => (string) Str::uuid(),
                'relation_type' => 'allocated',
                'notes' => 'Laptop kerja milik pelapor yang diinstal software tambahan.',
            ]
        );

        TicketAssignment::firstOrCreate(
            ['ticket_id' => $ticket4->id, 'technician_id' => $userTeknisi->id],
            [
                'id' => (string) Str::uuid(),
                'assigned_by' => $userTeknisi->id,
                'assignment_role' => 'lead',
                'assigned_at' => $tglTiket4->copy()->addMinutes(10),
            ]
        );

        TicketSlaTracking::updateOrCreate(
            ['ticket_id' => $ticket4->id],
            [
                'id' => (string) Str::uuid(),
                'sla_policy_id' => $slaLow->id,
                'start_time' => $tglTiket4,
                'due_time' => $tglTiket4->copy()->addHours(24),
                'resolved_time' => $tglSelesai4,
                'status' => 'achieved',
            ]
        );

        TicketComment::firstOrCreate(
            ['ticket_id' => $ticket4->id, 'comment' => 'Instalasi software dan pengaturan driver printer sharing selesai dilakukan. Sudah ditest print oleh user dengan lancar.'],
            [
                'id' => (string) Str::uuid(),
                'user_id' => $userTeknisi->id,
                'is_internal' => false,
            ]
        );
    }
}
