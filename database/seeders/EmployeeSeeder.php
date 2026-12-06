<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            [
                'auth_id' => 100,
                'name' => 'Dina Nur Auliana',
                'nup' => 51017,
                'division' => 'Human Capital dan Teknologi Informasi',
                'position' => 'Staf Sistem Sentralisasi Keuangan',
                'departement_code' => 'HCTI',
                'phone' => '083107274211',
                'employee_status' => 'active',
            ],
            [
                'auth_id' => 101,
                'name' => 'Indra Gunawan, S.Kom',
                'nup' => 51018,
                'division' => 'Divisi Teknologi Informasi',
                'position' => 'Senior IT Support Specialist',
                'departement_code' => 'IT',
                'phone' => '081234567890',
                'employee_status' => 'active',
            ],
            [
                'auth_id' => 102,
                'name' => 'Ahmad Fauzi, S.E.',
                'nup' => 51019,
                'division' => 'Divisi Keuangan dan Akuntansi',
                'position' => 'Staf Rekonsiliasi Kas',
                'departement_code' => 'FIN',
                'phone' => '082298469495',
                'employee_status' => 'active',
            ],
            [
                'auth_id' => 103,
                'name' => 'Siti Rahmawati, A.Md.',
                'nup' => 51020,
                'division' => 'Divisi Pelayanan & Operasional',
                'position' => 'Customer Care Supervisor',
                'departement_code' => 'OPS',
                'phone' => '081377889900',
                'employee_status' => 'active',
            ],
            [
                'auth_id' => 104,
                'name' => 'Budi Santoso, S.T.',
                'nup' => 51021,
                'division' => 'Divisi Teknologi Informasi',
                'position' => 'IT Support & Network Technician',
                'departement_code' => 'IT',
                'phone' => '081211223344',
                'employee_status' => 'active',
            ],
            [
                'auth_id' => 105,
                'name' => 'Rani Kusuma, S.E.',
                'nup' => 51022,
                'division' => 'Divisi Pengadaan & Logistik',
                'position' => 'Procurement & Asset Approval Officer',
                'departement_code' => 'PROC',
                'phone' => '081255667788',
                'employee_status' => 'active',
            ],
        ];

        foreach ($employees as $data) {
            Employee::updateOrCreate(
                ['auth_id' => $data['auth_id']],
                $data
            );
        }
    }
}
