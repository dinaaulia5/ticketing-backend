<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Bersihkan permission template lama yang bukan modul Helpdesk
        Permission::query()
            ->where(function ($q) {
                $q->where('name', 'like', 'training.%')
                    ->orWhere('name', 'like', 'training-type.%')
                    ->orWhere('name', 'like', 'training-category.%');
            })
            ->forceDelete();

        $permissions = [
            // 1. Tiket Helpdesk
            'tickets' => [
                'view',
                'view-all',
                'create',
                'update',
                'delete',
                'update-status',
                'assign',
            ],

            // 2. Kebijakan SLA
            'sla-policies' => [
                'view',
                'update',
            ],

            // 3. Inventaris Aset IT
            'assets' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            // 4. Pemeliharaan & Servis Aset
            'maintenances' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            // 5. Pengadaan & Persetujuan
            'procurements' => [
                'view',
                'create',
                'update',
                'delete',
                'approve',
            ],

            // 6. Lokasi Aset
            'locations' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            // 7. Master Kategori & Subsistem
            'categories' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            // 8. Data Pegawai / Karyawan
            'employees' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            // 9. Manajemen Pengguna
            'users' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            // 10. Peran Jabatan (Roles)
            'roles' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            // 11. Izin Akses (Permissions)
            'permissions' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            // 12. Laporan & Rekapitulasi
            'reports' => [
                'view',
                'export',
            ],
        ];

        foreach ($permissions as $module => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => "{$module}.{$action}",
                    'guard_name' => 'web',
                ]);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
