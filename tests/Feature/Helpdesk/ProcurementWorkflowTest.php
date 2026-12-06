<?php

use App\Models\Master\Category;
use App\Models\Permission;
use App\Models\Procurement\ProcurementRequest;
use App\Models\Role;
use App\Models\Ticket\Ticket;
use App\Models\User;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
});

test('procurement team can approve procurement requests and requester receives an in-app notification', function () {
    foreach (['procurements.view', 'procurements.create', 'procurements.approve', 'tickets.view'] as $name) {
        Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
    }

    $procurementRole = Role::firstOrCreate(
        ['slug' => 'tim-pengadaan'],
        ['name' => 'Tim Pengadaan', 'guard_name' => 'web', 'is_active' => true]
    );
    $procurementRole->syncPermissions(['procurements.view', 'procurements.approve']);

    $karyawanRole = Role::firstOrCreate(
        ['slug' => 'karyawan'],
        ['name' => 'Karyawan', 'guard_name' => 'web', 'is_active' => true]
    );
    $karyawanRole->syncPermissions(['tickets.view']);

    $teknisi = User::factory()->create(['name' => 'Teknisi Pengaju']);
    $approver = User::factory()->create(['name' => 'Tim Pengadaan']);
    $approver->assignRole($procurementRole);

    $karyawan = User::factory()->create(['name' => 'Karyawan Biasa']);
    $karyawan->assignRole($karyawanRole);

    $category = Category::create(['code' => 'CAT-HW', 'name' => 'Hardware']);
    $ticket = Ticket::create([
        'ticket_number' => 'TCK-PROC-001',
        'user_id' => $karyawan->id,
        'created_by' => $karyawan->id,
        'ticket_type' => 'service_request',
        'category_id' => $category->id,
        'title' => 'Pengajuan SSD NVMe 512GB',
        'description' => 'Upgrade laptop divisi keuangan',
        'priority' => 'medium',
        'status' => 'pending',
    ]);

    $procurement = ProcurementRequest::create([
        'ticket_id' => $ticket->id,
        'requested_by' => $teknisi->id,
        'request_number' => 'PR-20261203-001',
        'title' => 'Pembelian SSD NVMe 512GB',
        'description' => '1 unit SSD NVMe M.2',
        'status' => 'pending',
    ]);

    // Karyawan tanpa permission approve harus ditolak (403)
    $this->actingAs($karyawan)
        ->post(route('procurement-requests.approve', $procurement->id), [
            'status' => 'approved',
            'note' => 'Coba approve',
        ])
        ->assertForbidden();

    // Tim Pengadaan menyetujui pengajuan
    $this->actingAs($approver)
        ->post(route('procurement-requests.approve', $procurement->id), [
            'status' => 'approved',
            'note' => 'Disetujui sesuai anggaran IT Q4',
        ])
        ->assertRedirect(route('procurement-requests.index'));

    $procurement->refresh();

    expect($procurement->status)->toBe('approved')
        ->and($procurement->approvals()->count())->toBe(1)
        ->and($teknisi->notifications()->count())->toBe(1);
});
