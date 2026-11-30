<?php

namespace App\Http\Requests\Ticket;

use Illuminate\Foundation\Http\FormRequest;

class SlaPolicyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'priority' => ['required', 'string', 'in:critical,high,medium,low'],
            'response_time' => ['required', 'integer', 'min:1'],
            'resolution_time' => ['required', 'integer', 'min:1'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kebijakan SLA wajib diisi.',
            'priority.required' => 'Prioritas wajib dipilih.',
            'response_time.required' => 'Target waktu respon wajib diisi.',
            'response_time.min' => 'Waktu respon minimal 1 menit.',
            'resolution_time.required' => 'Target waktu penyelesaian wajib diisi.',
            'resolution_time.min' => 'Waktu penyelesaian minimal 1 menit.',
        ];
    }
}
