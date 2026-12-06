<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    // public function share(Request $request): array
    // {
    //     return [
    //         ...parent::share($request),
    //         'auth' => [
    //             'user' => $request->user(),
    //         ],

    //         'flash' => [
    //             'message' => fn() => $request->session()->get('message'),
    //             'type' => fn() => $request->session()->get('type'),
    //         ],
    //     ];
    // }

    public function share(Request $request): array
    {
        $user = $request->user();
        if ($user) {
            $user->loadMissing('employee');
        }

        return [
            ...parent::share($request),

            'auth' => [
                'user' => $user,

                'permissions' => $user
                    ? $user->getAllPermissions()
                    ->pluck('name')
                    ->values()
                    : [],

                'roles' => $user
                    ? $user->getRoleNames()
                    ->values()
                    : [],
            ],

            'notifications' => fn() => $user
                ? [
                    'unread_count' => $user->unreadNotifications()->count(),
                    'items' => $user->notifications()
                        ->latest()
                        ->take(8)
                        ->get()
                        ->map(function ($notif) {
                            $data = $notif->data ?? [];

                            return [
                                'id' => $notif->id,
                                'type' => $data['type'] ?? 'info',
                                'badge' => $data['badge'] ?? 'Info',
                                'title' => $data['title'] ?? 'Notifikasi Sistem',
                                'desc' => $data['desc'] ?? '',
                                'url' => $data['url'] ?? null,
                                'time' => $notif->created_at?->locale('id')->diffForHumans() ?? 'Baru saja',
                                'read' => ! is_null($notif->read_at),
                            ];
                        })
                        ->values(),
                ]
                : ['unread_count' => 0, 'items' => []],

            'flash_message' => fn() => [
                'message' => $request->session()->get('message'),
                'type' => $request->session()->get('type'),
            ],
        ];
    }
}
