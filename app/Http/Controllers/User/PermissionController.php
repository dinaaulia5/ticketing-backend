<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\PermissionResource;
use App\Http\Resources\User\RoleResource;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Supports\Pages\User\RolePage;
use Inertia\Response;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $roles = Role::query()
            ->select(['id', 'name', 'slug', 'description', 'is_active'])
            ->paginate(request()->load ?? 10)
            ->withQueryString();

        $permissions = Permission::query()
            ->select(['id', 'name', 'guard_name', 'created_at'])
            ->filter(request()->only(['search']))
            ->sorting(request()->only(['field', 'direction']))
            ->paginate(request()->load ?? 10)
            ->withQueryString();

        $totalRoles = Role::count();
        $activeRoles = Role::where('is_active', true)->count();
        $totalPermissions = Permission::count();
        $assignedUsersCount = User::has('roles')->count();

        return inertia('User/Role/Index', [
            'pageSettings' => fn() => RolePage::index(),
            'defaultTab' => 'permission',

            'statistics' => fn() => [
                'total_roles' => $totalRoles,
                'active_roles' => $activeRoles,
                'total_permissions' => $totalPermissions,
                'assigned_users' => $assignedUsersCount,
            ],

            'roles' => fn() => RoleResource::collection($roles)->additional([
                'meta' => [
                    'has_pages' => $roles->hasPages(),
                ],
            ]),

            'permissions' => fn() => PermissionResource::collection($permissions)->additional([
                'meta' => [
                    'has_pages' => $permissions->hasPages(),
                ],
            ]),

            'state' => fn() => [
                'page' => request()->page ?? 1,
                'search' => request()->search ?? '',
                'load' => request()->load ?? 10,
            ],

            'items' => fn() => RolePage::breadcrumbs(),
        ]);
    }
}
