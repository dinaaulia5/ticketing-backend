<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | 1. Super Admin (Akses Penuh Seluruh Sistem)
        |--------------------------------------------------------------------------
        */
        $superAdmin = Role::updateOrCreate(
            ['slug' => 'super-admin'],
            [
                'name' => 'Super Admin',
                'description' => 'Memiliki akses penuh ke seluruh modul sistem IT Helpdesk, manajemen akun, dan konfigurasi RBAC.',
                'guard_name' => 'web',
                'is_active' => true,
            ]
        );

        $allPermissions = Permission::where('guard_name', 'web')->get();
        $superAdmin->syncPermissions($allPermissions);

        /*
        |--------------------------------------------------------------------------
        | 2. Teknisi / IT Support (Penanganan Tiket, Aset, Maintenance, Laporan)
        |--------------------------------------------------------------------------
        */
        $teknisi = Role::updateOrCreate(
            ['slug' => 'teknisi'],
            [
                'name' => 'Teknisi',
                'description' => 'Tim IT Support yang menangani tiket layanan, pemeliharaan aset, pengadaan sparepart, dan laporan.',
                'guard_name' => 'web',
                'is_active' => true,
            ]
        );

        $teknisiPermissions = Permission::where('guard_name', 'web')
            ->whereIn('name', [
                'tickets.view',
                'tickets.view-all',
                'tickets.create',
                'tickets.update',
                'tickets.update-status',
                'tickets.assign',
                'assets.view',
                'assets.create',
                'assets.update',
                'maintenances.view',
                'maintenances.create',
                'maintenances.update',
                'procurements.view',
                'procurements.create',
                'procurements.update',
                'locations.view',
                'categories.view',
                'reports.view',
                'reports.export',
            ])
            ->get();

        $teknisi->syncPermissions($teknisiPermissions);

        /*
        |--------------------------------------------------------------------------
        | 3. Karyawan / User Pelapor (Pengajuan & Pemantauan Tiket Pribadi)
        |--------------------------------------------------------------------------
        */
        $karyawan = Role::updateOrCreate(
            ['slug' => 'karyawan'],
            [
                'name' => 'Karyawan',
                'description' => 'Pegawai/pemohon yang mengajukan tiket keluhan atau permintaan layanan IT dan memantau tiket miliknya.',
                'guard_name' => 'web',
                'is_active' => true,
            ]
        );

        $karyawanPermissions = Permission::where('guard_name', 'web')
            ->whereIn('name', [
                'tickets.view',
                'tickets.create',
            ])
            ->get();

        $karyawan->syncPermissions($karyawanPermissions);

        /*
        |--------------------------------------------------------------------------
        | 4. Tim Pengadaan / Procurement (Approval Pengadaan & Pencatatan Aset)
        |--------------------------------------------------------------------------
        */
        $pengadaan = Role::updateOrCreate(
            ['slug' => 'tim-pengadaan'],
            [
                'name' => 'Tim Pengadaan',
                'description' => 'Tim Pengadaan & Logistik yang meninjau, menyetujui pengadaan perangkat/sparepart skala besar, serta mencatat aset masuk.',
                'guard_name' => 'web',
                'is_active' => true,
            ]
        );

        $pengadaanPermissions = Permission::where('guard_name', 'web')
            ->whereIn('name', [
                'procurements.view',
                'procurements.create',
                'procurements.update',
                'procurements.approve',
                'assets.view',
                'assets.create',
                'assets.update',
                'tickets.view',
                'tickets.view-all',
                'reports.view',
                'reports.export',
            ])
            ->get();

        $pengadaan->syncPermissions($pengadaanPermissions);

        /*
        |--------------------------------------------------------------------------
        | Assign Role ke Akun Sample / Eksisting
        |--------------------------------------------------------------------------
        */
        $adminUser = User::where('email', 'dinakayla29@gmail.com')->first();
        if ($adminUser) {
            $adminUser->syncRoles([$superAdmin]);
        }

        User::whereIn('email', ['indra.it@company.id', 'budi.it@company.id'])
            ->get()
            ->each(fn(User $user) => $user->syncRoles([$teknisi]));

        $pengadaanUser = User::where('email', 'pengadaan@company.id')->first();
        if ($pengadaanUser) {
            $pengadaanUser->syncRoles([$pengadaan]);
        }

        // Berikan role Karyawan ke akun pelapor atau user lain yang belum memiliki role
        User::query()
            ->whereDoesntHave('roles')
            ->get()
            ->each(function (User $user) use ($karyawan) {
                $user->syncRoles([$karyawan]);
            });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
