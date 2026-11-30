<?php

namespace App\Supports\Pages\Report;

class ReportPage
{
    public static function index(): array
    {
        return [
            'title' => 'Laporan & Rekapitulasi Eksekutif',
            'subtitle' => 'Pusat rekapitulasi data layanan helpdesk IT, inventaris aset, pemeliharaan perangkat, dan pengadaan.',
            'banner' => [
                'title' => 'Laporan & Rekapitulasi Terpadu',
                'subtitle' => 'Ekspor data, pantau efektivitas kinerja SLA, kalkulasi biaya pemeliharaan, serta cetak laporan resmi pimpinan.',
            ],
        ];
    }

    public static function breadcrumbs(): array
    {
        return [
            [
                'label' => 'Dashboard',
                'href' => route('dashboard'),
            ],
            [
                'label' => 'Laporan & Analitik',
            ],
            [
                'label' => 'Laporan & Rekapitulasi',
            ],
        ];
    }
}
