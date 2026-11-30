<?php

namespace App\Supports\Pages\Ticket;

class SlaPolicyPage
{
    public static function index(): array
    {
        return [
            'title' => 'Kebijakan SLA (Service Level Agreement)',
            'subtitle' => 'Konfigurasi target batas waktu respon dan penyelesaian tiket IT berdasarkan tingkat prioritas.',
            'banner' => [
                'title' => 'Service Level Agreement (SLA)',
                'subtitle' => 'Standar komitmen waktu penanganan insiden dan permintaan layanan IT untuk menjaga mutu operasional.',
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
                'label' => 'Layanan Helpdesk',
            ],
            [
                'label' => 'Kebijakan SLA',
            ],
        ];
    }
}
