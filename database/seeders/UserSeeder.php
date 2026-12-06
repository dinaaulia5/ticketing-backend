<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'auth_id' => 100,
                'email' => 'dinakayla29@gmail.com',
                'role' => 'Super Admin',
            ],
            [
                'auth_id' => 101,
                'email' => 'indra.it@company.id',
                'role' => 'Teknisi',
            ],
            [
                'auth_id' => 104,
                'email' => 'budi.it@company.id',
                'role' => 'Teknisi',
            ],
            [
                'auth_id' => 102,
                'email' => '411253006@mahasiswa.undira.ac.id',
                'role' => 'Karyawan',
            ],
            [
                'auth_id' => 103,
                'email' => 'siti.rahmawati@company.id',
                'role' => 'Karyawan',
            ],
            [
                'auth_id' => 105,
                'email' => 'pengadaan@company.id',
                'role' => 'Tim Pengadaan',
            ],
        ];

        foreach ($accounts as $account) {
            $employee = Employee::where('auth_id', $account['auth_id'])->first();

            if (! $employee) {
                continue;
            }

            $user = User::updateOrCreate(
                ['employee_id' => $employee->id],
                [
                    'email' => $account['email'],
                    'name' => $employee->name,
                    'password' => Hash::make('password'),
                ]
            );

            // Pasangkan role langsung jika RoleSeeder sudah dijalankan
            $role = Role::where('name', $account['role'])->first();
            if ($role) {
                $user->syncRoles([$role]);
            }
        }
    }
}
