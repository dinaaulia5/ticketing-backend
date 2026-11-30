<?php

namespace App\Http\Requests\Ticket;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->input('category_id');
        $isIncident = $this->input('ticket_type') === 'incident';
        $isServiceRequest = $this->input('ticket_type') === 'service_request';

        return [
            'ticket_type' => [
                'required',
                'string',
                Rule::in(['incident', 'service_request']),
            ],

            'category_id' => [
                'required',
                'uuid',
                Rule::exists('categories', 'id')
                    ->whereNull('deleted_at'),
            ],

            'subsystem_id' => [
                'nullable',
                'uuid',
                Rule::exists('subsystems', 'id')
                    ->where('category_id', $categoryId)
                    ->whereNull('deleted_at'),
            ],

            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                Rule::requiredIf($isIncident),
                'nullable',
                'string',
            ],

            'impact' => [
                'nullable',
                'string',
                Rule::in(['low', 'medium', 'high']),
            ],

            'urgency' => [
                'nullable',
                'string',
                Rule::in(['low', 'medium', 'high']),
            ],

            // Asset Linking (Incident / Request)
            'asset_id' => [
                'nullable',
                'uuid',
                Rule::exists('assets', 'id')->whereNull('deleted_at'),
            ],

            'asset_notes' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Service Request Specific Fields
            'request_type' => [
                Rule::requiredIf($isServiceRequest),
                'nullable',
                'string',
                Rule::in(['hardware', 'software', 'access', 'account', 'other']),
            ],

            'item_name' => [
                Rule::requiredIf($isServiceRequest),
                'nullable',
                'string',
                'max:150',
            ],

            'quantity' => [
                'nullable',
                'integer',
                'min:1',
                'max:1000',
            ],

            'needed_at' => [
                'nullable',
                'date',
            ],

            'justification' => [
                Rule::requiredIf($isServiceRequest),
                'nullable',
                'string',
            ],

            'attachments' => [
                'nullable',
                'array',
                'max:5',
            ],

            'attachments.*' => [
                'file',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
                'max:5120',
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $files = $this->file('attachments', []);

            $totalSize = collect($files)
                ->sum(fn($file) => $file->getSize());

            if ($totalSize > 25 * 1024 * 1024) {
                $validator->errors()->add(
                    'attachments',
                    'Total ukuran lampiran maksimal 25 MB.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'ticket_type.required' => 'Jenis tiket wajib dipilih.',
            'ticket_type.in' => 'Jenis tiket tidak valid.',

            'category_id.required' => 'Kategori layanan wajib dipilih.',
            'category_id.exists' => 'Kategori tidak ditemukan atau tidak aktif.',

            'subsystem_id.exists' => 'Subsystem tidak sesuai dengan kategori yang dipilih.',

            'title.required' => 'Judul tiket wajib diisi.',
            'title.max' => 'Judul tiket maksimal 150 karakter.',

            'description.required' => 'Deskripsi kendala wajib diisi untuk tiket incident.',

            'request_type.required' => 'Jenis permohonan layanan wajib dipilih.',
            'request_type.in' => 'Jenis permohonan layanan tidak valid.',

            'item_name.required' => 'Nama barang atau layanan yang diminta wajib diisi.',
            'item_name.max' => 'Nama barang/layanan maksimal 150 karakter.',

            'quantity.integer' => 'Jumlah harus berupa angka.',
            'quantity.min' => 'Jumlah minimal 1 unit.',

            'needed_at.date' => 'Format tanggal dibutuhkan tidak valid.',

            'justification.required' => 'Alasan / justifikasi kebutuhan wajib diisi.',

            'asset_id.exists' => 'Aset yang dipilih tidak valid atau tidak terdaftar.',

            'impact.in' => 'Nilai impact tidak valid.',
            'urgency.in' => 'Nilai urgency tidak valid.',
        ];
    }
}
