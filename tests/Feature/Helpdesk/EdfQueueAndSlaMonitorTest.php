<?php

use App\Mail\TicketNotificationMail;
use App\Models\Master\Category;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Ticket\SlaPolicy;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketAssignment;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Mail::fake();
    Http::fake();
});

test('EDF scope orders active tickets by earliest SLA deadline first, followed by pending and resolved tickets', function () {
    $category = Category::create(['code' => 'CAT-HW', 'name' => 'Hardware']);
    $policy = SlaPolicy::create([
        'name' => 'SLA Test',
        'priority' => 'medium',
        'response_time' => 30,
        'resolution_time' => 240,
        'is_active' => true,
    ]);
    $user = User::factory()->create();

    $makeTicket = function (string $number, string $status, int $dueOffsetMinutes) use ($category, $policy, $user) {
        $ticket = Ticket::create([
            'ticket_number' => $number,
            'user_id' => $user->id,
            'created_by' => $user->id,
            'ticket_type' => 'incident',
            'category_id' => $category->id,
            'title' => "Tiket {$number}",
            'description' => 'Deskripsi',
            'priority' => 'medium',
            'status' => $status,
        ]);

        $ticket->slaTracking()->create([
            'sla_policy_id' => $policy->id,
            'start_time' => now()->subHours(2),
            'due_time' => now()->addMinutes($dueOffsetMinutes),
            'status' => match ($status) {
                'pending' => 'paused',
                'resolved', 'closed' => 'achieved',
                default => 'running',
            },
        ]);

        return $ticket;
    };

    // Buat dalam urutan acak
    $makeTicket('TCK-DONE', 'resolved', -300);      // Selesai (harus paling bawah meski due lama)
    $makeTicket('TCK-LATER', 'open', 180);          // Aktif sisa 3 jam
    $makeTicket('TCK-PAUSED', 'pending', 10);       // Pending/Paused (setelah aktif)
    $makeTicket('TCK-OVERDUE', 'in_progress', -45); // Aktif lewat 45 menit (harus #1)
    $makeTicket('TCK-SOON', 'open', 30);            // Aktif sisa 30 menit (harus #2)

    $orderedNumbers = Ticket::query()
        ->orderByEdf('asc')
        ->pluck('ticket_number')
        ->all();

    expect($orderedNumbers)->toBe([
        'TCK-OVERDUE',
        'TCK-SOON',
        'TCK-LATER',
        'TCK-PAUSED',
        'TCK-DONE',
    ]);
});

test('tickets:check-sla command alerts near-breach once, marks overdue running tickets as breached, and skips paused or resolved tickets', function () {
    Permission::firstOrCreate(['name' => 'tickets.view', 'guard_name' => 'web']);
    $adminRole = Role::firstOrCreate(
        ['slug' => 'super-admin'],
        ['name' => 'Super Admin', 'guard_name' => 'web', 'is_active' => true]
    );
    $techRole = Role::firstOrCreate(
        ['slug' => 'teknisi'],
        ['name' => 'Teknisi', 'guard_name' => 'web', 'is_active' => true]
    );

    $admin = User::factory()->create(['name' => 'Admin SLA']);
    $admin->assignRole($adminRole);

    $tech = User::factory()->create(['name' => 'Teknisi PIC']);
    $tech->assignRole($techRole);

    $reporter = User::factory()->create(['name' => 'Pelapor']);
    $category = Category::create(['code' => 'CAT-NET', 'name' => 'Jaringan']);
    $policy = SlaPolicy::create([
        'name' => 'SLA High',
        'priority' => 'high',
        'response_time' => 30,
        'resolution_time' => 120,
        'is_active' => true,
    ]);

    $assignPic = function (Ticket $ticket) use ($tech, $admin) {
        TicketAssignment::create([
            'ticket_id' => $ticket->id,
            'technician_id' => $tech->id,
            'assigned_by' => $admin->id,
            'assignment_role' => 'primary',
            'assigned_at' => now(),
        ]);
    };

    // 1. Near breach: durasi 120 menit, sudah berjalan 100 menit (sisa 20 menit = 16.7% <= 25%)
    $nearTicket = Ticket::create([
        'ticket_number' => 'TCK-NEAR-001',
        'user_id' => $reporter->id,
        'created_by' => $reporter->id,
        'ticket_type' => 'incident',
        'category_id' => $category->id,
        'title' => 'Router lantai 2 gangguan',
        'description' => 'Packet loss tinggi',
        'priority' => 'high',
        'status' => 'in_progress',
    ]);
    $assignPic($nearTicket);
    $nearTracking = $nearTicket->slaTracking()->create([
        'sla_policy_id' => $policy->id,
        'start_time' => now()->subMinutes(100),
        'due_time' => now()->addMinutes(20),
        'status' => 'running',
    ]);

    // 2. Breached: sudah melewati due_time 10 menit lalu
    $overdueTicket = Ticket::create([
        'ticket_number' => 'TCK-BREACH-001',
        'user_id' => $reporter->id,
        'created_by' => $reporter->id,
        'ticket_type' => 'incident',
        'category_id' => $category->id,
        'title' => 'Switch inti mati',
        'description' => 'Semua port mati',
        'priority' => 'high',
        'status' => 'open',
    ]);
    $assignPic($overdueTicket);
    $overdueTracking = $overdueTicket->slaTracking()->create([
        'sla_policy_id' => $policy->id,
        'start_time' => now()->subMinutes(130),
        'due_time' => now()->subMinutes(10),
        'status' => 'running',
    ]);

    // 3. Paused ticket (status pending) -> tidak boleh ditandai breached meski due_time lewat
    $pausedTicket = Ticket::create([
        'ticket_number' => 'TCK-PAUSED-001',
        'user_id' => $reporter->id,
        'created_by' => $reporter->id,
        'ticket_type' => 'incident',
        'category_id' => $category->id,
        'title' => 'Menunggu vendor ISP',
        'description' => 'Pending konfirmasi',
        'priority' => 'high',
        'status' => 'pending',
    ]);
    $pausedTracking = $pausedTicket->slaTracking()->create([
        'sla_policy_id' => $policy->id,
        'start_time' => now()->subHours(5),
        'due_time' => now()->subHour(),
        'status' => 'paused',
        'paused_at' => now()->subHours(2),
    ]);

    // Eksekusi pertama
    $this->artisan('tickets:check-sla')
        ->expectsOutputToContain('Diperiksa: 2 | Peringatan Mendekati SLA: 1 | Ditandai Breached: 1')
        ->assertSuccessful();

    $nearTracking->refresh();
    $overdueTracking->refresh();
    $pausedTracking->refresh();

    expect($nearTracking->status)->toBe('running')
        ->and($nearTracking->near_breach_notified_at)->not->toBeNull()
        ->and($overdueTracking->status)->toBe('breached')
        ->and($overdueTracking->breached_notified_at)->not->toBeNull()
        ->and($pausedTracking->status)->toBe('paused')
        ->and($pausedTracking->breached_notified_at)->toBeNull();

    // Teknisi PIC & Admin harus menerima 2 notifikasi (1 near_breach + 1 breached)
    expect($tech->notifications()->count())->toBe(2)
        ->and($admin->notifications()->count())->toBe(2);

    Mail::assertSent(TicketNotificationMail::class, 4);

    // Eksekusi kedua -> near_breach tidak boleh dikirim ulang (anti-spam)
    $this->artisan('tickets:check-sla')
        ->expectsOutputToContain('Diperiksa: 1 | Peringatan Mendekati SLA: 0 | Ditandai Breached: 0')
        ->assertSuccessful();

    expect($tech->notifications()->count())->toBe(2);
});
