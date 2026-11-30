<?php

namespace App\Http\Controllers;

use App\Enums\MessageType;
use App\Http\Requests\User\UserRequest;
use App\Http\Resources\User\UserResource;
use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use App\Supports\Pages\User\UserPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Response;
use Throwable;

class UserController extends Controller
{
    public function index(): Response
    {
        $users = User::query()
            ->with(['employee', 'roles'])
            ->filter(request()->only(['search']))
            ->sorting(request()->only(['field', 'direction']))
            ->paginate(request()->load ?? 10)
            ->withQueryString();

        $totalUsers = User::count();
        $withEmployeeCount = User::whereNotNull('employee_id')->count();
        $totalRolesCount = Role::where('is_active', true)->count();
        $adminCount = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['admin', 'Administrator', 'Super Admin', 'super-admin', 'IT Support', 'Teknisi']);
        })->count();

        return inertia('User/Index', [
            'pageSettings' => fn() => UserPage::index(),

            'statistics' => fn() => [
                'total' => $totalUsers,
                'with_employee' => $withEmployeeCount,
                'total_roles' => $totalRolesCount,
                'admin_count' => $adminCount,
            ],

            'users' => fn() => UserResource::collection($users)->additional([
                'meta' => [
                    'has_pages' => $users->hasPages(),
                ],
            ]),

            'roles' => fn() => Role::query()->select(['id', 'name'])->where('is_active', true)->get(),

            'employees' => fn() => Employee::query()->select(['id', 'name', 'nup'])->get(),

            'state' => fn() => [
                'page' => request()->page ?? 1,
                'search' => request()->search ?? '',
                'load' => request()->load ?? 10,
                'field' => request()->field ?? 'created_at',
                'direction' => request()->direction ?? 'desc',
            ],

            'items' => fn() => UserPage::breadcrumbs(),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'employee_id' => $request->employee_id,
            ]);

            if ($request->filled('roles')) {
                $user->syncRoles($request->roles);
            }

            flashMessage(MessageType::CREATED->message('Pengguna'));

            return to_route('users.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('users.index');
        }
    }

    public function update(UserRequest $request, string $id): RedirectResponse
    {
        try {
            $user = User::query()->findOrFail($id);

            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'employee_id' => $request->employee_id,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            if ($request->has('roles')) {
                $user->syncRoles($request->roles ?? []);
            }

            flashMessage(MessageType::UPDATED->message('Pengguna'));

            return to_route('users.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('users.index');
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $user = User::query()->findOrFail($id);
            $user->delete();

            flashMessage(MessageType::DELETE->message('Pengguna'));

            return to_route('users.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('users.index');
        }
    }
}
