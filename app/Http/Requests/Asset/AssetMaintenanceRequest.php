<?php

namespace App\Http\Requests\Asset;

use Illuminate\Foundation\Http\FormRequest;

class AssetMaintenanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'asset_id' => ['required', 'uuid', 'exists:assets,id'],
            'ticket_id' => ['nullable', 'uuid', 'exists:tickets,id'],
            'maintenance_type' => ['required', 'string', 'in:corrective,preventive,upgrade'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'vendor_name' => ['nullable', 'string', 'max:100'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'completion_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['nullable', 'string', 'in:in_progress,completed,cancelled'],
        ];
    }

    public function messages(): array
    {
        return [
            'asset_id.required' => 'Aset yang diservis wajib dipilih.',
            'asset_id.exists' => 'Data aset tidak ditemukan.',
            'maintenance_type.required' => 'Jenis perawatan wajib dipilih.',
            'title.required' => 'Judul / kendala perawatan wajib diisi.',
            'start_date.required' => 'Tanggal mulai perawatan wajib diisi.',
            'completion_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ];
    }
}
