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

function seedTicketRbac(): array
{
    $permissions = [
        'tickets.view',
        'tickets.view-all',
        'tickets.create',
        'tickets.update',
        'tickets.update-status',
        'tickets.assign',
    ];

    foreach ($permissions as $name) {
        Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
    }

    $karyawanRole = Role::firstOrCreate(
        ['slug' => 'karyawan'],
        ['name' => 'Karyawan', 'guard_name' => 'web', 'is_active' => true]
    );
    $karyawanRole->syncPermissions(['tickets.view', 'tickets.create']);

    $teknisiRole = Role::firstOrCreate(
        ['slug' => 'teknisi'],
        ['name' => 'Teknisi', 'guard_name' => 'web', 'is_active' => true]
    );
    $teknisiRole->syncPermissions([
        'tickets.view',
        'tickets.view-all',
        'tickets.create',
        'tickets.update',
        'tickets.update-status',
    ]);

    return [$karyawanRole, $teknisiRole];
}

test('creating a ticket calculates ITIL priority, creates SLA tracking, runs least-loaded auto-assignment, and sends notifications', function () {
    [$karyawanRole, $teknisiRole] = seedTicketRbac();

    $category = Category::create([
        'code' => 'CAT-HW',
        'name' => 'Hardware',
        'description' => 'Perangkat keras',
    ]);

    $slaPolicy = SlaPolicy::create([
        'name' => 'SLA Critical',
        'priority' => 'critical',
        'response_time' => 15,
        'resolution_time' => 120,
        'is_active' => true,
    ]);

    $reporter = User::factory()->create();
    $reporter->assignRole($karyawanRole);

    // Teknisi A sudah punya 2 tiket aktif
    $busyTech = User::factory()->create(['name' => 'Teknisi Sibuk']);
    $busyTech->assignRole($teknisiRole);
    for ($i = 1; $i <= 2; $i++) {
        $existing = Ticket::create([
            'ticket_number' => "TCK-SEED-00{$i}",
            'user_id' => $reporter->id,
            'created_by' => $reporter->id,
            'ticket_type' => 'incident',
            'category_id' => $category->id,
            'title' => "Tiket Lama {$i}",
            'description' => 'Kendala lama',
            'priority' => 'medium',
            'status' => 'in_progress',
        ]);
        TicketAssignment::create([
            'ticket_id' => $existing->id,
            'technician_id' => $busyTech->id,
            'assigned_by' => $busyTech->id,
            'assignment_role' => 'primary',
            'assigned_at' => now(),
        ]);
    }

    // Teknisi B tidak punya beban tiket aktif (Least-Loaded)
    $freeTech = User::factory()->create(['name' => 'Teknisi Senggang']);
    $freeTech->assignRole($teknisiRole);

    $response = $this->actingAs($reporter)->post(route('tickets.store'), [
        'ticket_type' => 'incident',
        'category_id' => $category->id,
        'title' => 'Server utama down total',
        'description' => 'Aplikasi tidak bisa diakses seluruh divisi.',
        'impact' => 'high',
        'urgency' => 'high',
    ]);

    $response->assertRedirect(route('tickets.index'));

    $ticket = Ticket::where('title', 'Server utama down total')->firstOrFail();

    expect($ticket->priority)->toBe('critical')
        ->and($ticket->status)->toBe('in_progress')
        ->and($ticket->slaTracking)->not->toBeNull()
        ->and($ticket->slaTracking->sla_policy_id)->toBe($slaPolicy->id)
        ->and($ticket->slaTracking->status)->toBe('running');

    // Least-loaded technician harus terpilih sebagai PIC utama
    $assignment = $ticket->activeAssignments()->first();
    expect($assignment)->not->toBeNull()
        ->and($assignment->technician_id)->toBe($freeTech->id)
        ->and($assignment->assignment_role)->toBe('primary');

    // Notifikasi In-App & Email terkirim
    expect($reporter->notifications()->count())->toBeGreaterThanOrEqual(1)
        ->and($freeTech->notifications()->count())->toBeGreaterThanOrEqual(1);

    Mail::assertSent(TicketNotificationMail::class);
});

test('karyawan data scoping restricts viewing other users tickets and blocks status updates', function () {
    [$karyawanRole, $teknisiRole] = seedTicketRbac();

    $category = Category::create(['code' => 'CAT-NET', 'name' => 'Jaringan']);

    $karyawanA = User::factory()->create();
    $karyawanA->assignRole($karyawanRole);

    $karyawanB = User::factory()->create();
    $karyawanB->assignRole($karyawanRole);

    $teknisi = User::factory()->create();
    $teknisi->assignRole($teknisiRole);

    $ticketA = Ticket::create([
        'ticket_number' => 'TCK-SCOPE-001',
        'user_id' => $karyawanA->id,
        'created_by' => $karyawanA->id,
        'ticket_type' => 'incident',
        'category_id' => $category->id,
        'title' => 'WiFi Karyawan A Bermasalah',
        'description' => 'Putus nyambung',
        'priority' => 'medium',
        'status' => 'open',
    ]);

    $ticketB = Ticket::create([
        'ticket_number' => 'TCK-SCOPE-002',
        'user_id' => $karyawanB->id,
        'created_by' => $karyawanB->id,
        'ticket_type' => 'incident',
        'category_id' => $category->id,
        'title' => 'Laptop Karyawan B Lambat',
        'description' => 'Butuh cek SSD',
        'priority' => 'low',
        'status' => 'open',
    ]);

    // Karyawan A boleh lihat miliknya, tapi ditolak (403) melihat tiket Karyawan B
    $this->actingAs($karyawanA)->get(route('tickets.show', $ticketA->id))->assertOk();
    $this->actingAs($karyawanA)->get(route('tickets.show', $ticketB->id))->assertForbidden();

    // Karyawan tidak boleh ubah status tiket
    $this->actingAs($karyawanA)
        ->patch(route('tickets.status.update', $ticketA->id), ['status' => 'resolved'])
        ->assertForbidden();

    // Teknisi dapat melihat tiket siapa saja
    $this->actingAs($teknisi)->get(route('tickets.show', $ticketB->id))->assertOk();
});

test('pausing ticket to pending freezes SLA and resuming extends due_time before resolving as achieved', function () {
    [, $teknisiRole] = seedTicketRbac();

    $category = Category::create(['code' => 'CAT-SOFT', 'name' => 'Software']);
    $policy = SlaPolicy::create([
        'name' => 'SLA Medium',
        'priority' => 'medium',
        'response_time' => 60,
        'resolution_time' => 240,
        'is_active' => true,
    ]);

    $reporter = User::factory()->create();
    $teknisi = User::factory()->create();
    $teknisi->assignRole($teknisiRole);

    $start = now();
    $originalDue = $start->copy()->addMinutes(240);

    $ticket = Ticket::create([
        'ticket_number' => 'TCK-PAUSE-001',
        'user_id' => $reporter->id,
        'created_by' => $reporter->id,
        'ticket_type' => 'incident',
        'category_id' => $category->id,
        'title' => 'Butuh lisensi software tambahan',
        'description' => 'Menunggu pengadaan',
        'priority' => 'medium',
        'status' => 'in_progress',
    ]);

    $tracking = $ticket->slaTracking()->create([
        'sla_policy_id' => $policy->id,
        'start_time' => $start,
        'due_time' => $originalDue,
        'status' => 'running',
        'near_breach_notified_at' => $start->copy()->subMinute(),
    ]);

    // 1. Pindah ke pending -> SLA di-pause
    $this->actingAs($teknisi)
        ->patch(route('tickets.status.update', $ticket->id), [
            'status' => 'pending',
            'notes' => 'Menunggu komponen datang',
        ])
        ->assertRedirect();

    $tracking->refresh();
    expect($tracking->status)->toBe('paused')
        ->and($tracking->paused_at)->not->toBeNull();

    // Simulasi jeda selama 15 menit (900 detik)
    $this->travel(15)->minutes();

    // 2. Resume ke in_progress -> due_time diperpanjang ~900 detik & near_breach di-reset
    $this->actingAs($teknisi)
        ->patch(route('tickets.status.update', $ticket->id), [
            'status' => 'in_progress',
            'notes' => 'Komponen sudah tersedia',
        ])
        ->assertRedirect();

    $tracking->refresh();
    expect($tracking->status)->toBe('running')
        ->and($tracking->paused_at)->toBeNull()
        ->and($tracking->near_breach_notified_at)->toBeNull()
        ->and($tracking->total_paused_seconds)->toBeGreaterThanOrEqual(899)
        ->and($tracking->due_time->timestamp)->toBeGreaterThanOrEqual($originalDue->timestamp + 899);

    // 3. Selesaikan tiket sebelum tenggat -> status SLA menjadi achieved
    $this->actingAs($teknisi)
        ->patch(route('tickets.status.update', $ticket->id), [
            'status' => 'resolved',
            'notes' => 'Sudah terpasang normal',
        ])
        ->assertRedirect();

    $tracking->refresh();
    expect($tracking->status)->toBe('achieved')
        ->and($tracking->resolved_time)->not->toBeNull();
});
