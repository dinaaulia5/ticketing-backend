<?php

namespace App\Supports\Pages;

class DashboardPage
{
    public static function index(): array
    {
        return [
            'title' => 'Dashboard',
            'subtitle' => 'Berikut ringkasan layanan IT di PT XYZ hari ini.',
            'banner' => [
                'title' => 'Selamat Datang, Dina',
                'subtitle' => 'Berikut ringkasan layanan IT di PT XYZ hari ini.',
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
                'label' => 'Overview',
            ],
        ];
    }
}
