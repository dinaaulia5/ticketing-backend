<?php

namespace App\Supports\Pages\Asset;

class AssetMaintenancePage
{
    public static function index(): array
    {
        return [
            'title' => 'Pemeliharaan & Servis Aset',
            'subtitle' => 'Kelola riwayat servis, pemeliharaan berkala, dan upgrade perangkat IT perusahaan.',
            'create' => 'Catat Perawatan',
            'banner' => [
                'title' => 'Pemeliharaan & Servis Aset',
                'subtitle' => 'Pantau status perbaikan, pemeliharaan berkala, dan akumulasi biaya servis inventaris IT.',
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
                'label' => 'Pemeliharaan & Servis',
            ],
        ];
    }
}
