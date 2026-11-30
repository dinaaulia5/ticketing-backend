<?php

namespace App\Supports\Pages\User;

class UserPage
{
    public static function index(): array
    {
        return [
            'title' => 'Data Pengguna',
            'subtitle' => 'Kelola akun pengguna dan penugasan peran dalam sistem.',
            'create' => 'Tambah Pengguna',
            'banner' => [
                'title' => 'Manajemen Pengguna',
                'subtitle' => 'Kelola akun pengguna untuk memastikan hak akses dan otentikasi aman.',
            ],
        ];
    }

    public static function create(): array
    {
        return [
            'title' => 'Tambah Pengguna',
            'subtitle' => 'Tambahkan akun pengguna baru ke dalam sistem.',
            'method' => 'POST',
            'action' => route('users.store'),
        ];
    }

    public static function edit($user): array
    {
        return [
            'title' => 'Perbarui Pengguna',
            'subtitle' => 'Perbarui informasi akun pengguna yang sudah terdaftar.',
            'method' => 'PUT',
            'action' => route('users.update', $user),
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
                'label' => 'Pengguna',
            ],
        ];
    }
}
