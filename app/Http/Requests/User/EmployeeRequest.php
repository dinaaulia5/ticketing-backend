<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id ?? $this->route('employee');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'auth_id' => [
                'required',
                'integer',
                Rule::unique('employees', 'auth_id')->ignore($employeeId),
            ],
            'nup' => [
                'required',
                'integer',
                Rule::unique('employees', 'nup')->ignore($employeeId),
            ],
            'division' => [
                'required',
                'string',
                'max:255',
            ],
            'position' => [
                'required',
                'string',
                'max:255',
            ],
            'departement_code' => [
                'required',
                'string',
                'max:50',
            ],
            'employee_status' => [
                'required',
                'string',
                Rule::in(['active', 'deactive', 'suspend']),
            ],
        ];
    }
}
