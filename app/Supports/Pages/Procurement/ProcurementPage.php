<?php

namespace App\Supports\Pages\Procurement;

class ProcurementPage
{
    public static function index(): array
    {
        return [
            'title' => 'Pengadaan & Persetujuan (Procurement & Approval)',
            'subtitle' => 'Kelola pengajuan kebutuhan perangkat IT dan verifikasi persetujuan pimpinan.',
            'create' => 'Ajukan Permintaan Pengadaan',
            'banner' => [
                'title' => 'Pengadaan & Persetujuan Aset IT',
                'subtitle' => 'Pantau pengajuan kebutuhan perangkat baru, eskalasi tiket penggantian unit, dan keputusan persetujuan manajemen.',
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
                'label' => 'Aset & Inventaris',
            ],
            [
                'label' => 'Pengadaan & Approval',
            ],
        ];
    }
}
