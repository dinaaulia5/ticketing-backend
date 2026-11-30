<?php

namespace App\Http\Controllers\User;

use App\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\EmployeeRequest;
use App\Http\Resources\User\EmployeeResource;
use App\Models\Employee;
use App\Supports\Pages\User\EmployeePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;
use Throwable;

class EmployeeController extends Controller
{
    public function index(): Response
    {
        $employees = Employee::query()
            ->with('user')
            ->filter(request()->only(['search']))
            ->sorting(request()->only(['field', 'direction']))
            ->paginate(request()->load ?? 10)
            ->withQueryString();

        return inertia('User/Employee/Index', [
            'pageSettings' => fn() => EmployeePage::index(),

            'employees' => fn() => EmployeeResource::collection($employees)->additional([
                'meta' => [
                    'has_pages' => $employees->hasPages(),
                ],
            ]),

            'state' => fn() => [
                'page' => request()->page ?? 1,
                'search' => request()->search ?? '',
                'load' => request()->load ?? 10,
                'field' => request()->field ?? 'created_at',
                'direction' => request()->direction ?? 'desc',
            ],

            'items' => fn() => EmployeePage::breadcrumbs(),
        ]);
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        try {
            Employee::create([
                'name' => $request->name,
                'auth_id' => $request->auth_id,
                'nup' => $request->nup,
                'division' => $request->division,
                'position' => $request->position,
                'departement_code' => $request->departement_code,
                'employee_status' => $request->employee_status,
            ]);

            flashMessage(MessageType::CREATED->message('Karyawan'));

            return to_route('employees.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('employees.index');
        }
    }

    public function update(EmployeeRequest $request, string $id): RedirectResponse
    {
        try {
            $employee = Employee::query()->findOrFail($id);

            $employee->update([
                'name' => $request->name,
                'auth_id' => $request->auth_id,
                'nup' => $request->nup,
                'division' => $request->division,
                'position' => $request->position,
                'departement_code' => $request->departement_code,
                'employee_status' => $request->employee_status,
            ]);

            flashMessage(MessageType::UPDATED->message('Karyawan'));

            return to_route('employees.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('employees.index');
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $employee = Employee::query()->findOrFail($id);
            $employee->delete();

            flashMessage(MessageType::DELETE->message('Karyawan'));

            return to_route('employees.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');

            return to_route('employees.index');
        }
    }
}
