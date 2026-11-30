<?php

namespace Database\Seeders;

use App\Models\Ticket\SlaPolicy;
use Illuminate\Database\Seeder;

class SlaPolicySeeder extends Seeder
{
    public function run(): void
    {
        $policies = [
            [
                'name' => 'SLA Prioritas Kritis (Critical)',
                'description' => 'Untuk gangguan skala besar / sistem utama mati (Server, Database, ERP).',
                'priority' => 'critical',
                'response_time' => 15, // 15 menit
                'resolution_time' => 120, // 2 jam
            ],
            [
                'name' => 'SLA Prioritas Tinggi (High)',
                'description' => 'Untuk kendala operasional mendesak pada perangkat kerja utama.',
                'priority' => 'high',
                'response_time' => 30, // 30 menit
                'resolution_time' => 240, // 4 jam
            ],
            [
                'name' => 'SLA Prioritas Sedang (Medium)',
                'description' => 'Untuk kendala atau permintaan layanan standar sehari-hari.',
                'priority' => 'medium',
                'response_time' => 60, // 1 jam
                'resolution_time' => 480, // 8 jam
            ],
            [
                'name' => 'SLA Prioritas Rendah (Low)',
                'description' => 'Untuk permohonan informasi, penggantian minor, atau konsultasi.',
                'priority' => 'low',
                'response_time' => 120, // 2 jam
                'resolution_time' => 1440, // 24 jam (1 hari kerja)
            ],
        ];

        foreach ($policies as $policy) {
            SlaPolicy::updateOrCreate(
                ['priority' => $policy['priority']],
                $policy
            );
        }
    }
}
