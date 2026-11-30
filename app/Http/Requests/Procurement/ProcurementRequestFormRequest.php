<?php

namespace App\Http\Requests\Procurement;

use Illuminate\Foundation\Http\FormRequest;

class ProcurementRequestFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'ticket_id' => ['nullable', 'uuid', 'exists:tickets,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Judul Pengajuan',
            'description' => 'Deskripsi Kebutuhan',
            'ticket_id' => 'Tiket Terkait',
        ];
    }
}
