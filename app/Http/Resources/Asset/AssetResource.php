<?php

namespace App\Http\Resources\Asset;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'asset_code' => $this->asset_code,
            'name' => $this->name,

            // Category
            'category' => [
                'id' => $this->asset_category_id,
                'code' => $this->category?->code,
                'name' => $this->category?->name,
            ],

            // Asset Information
            'brand' => $this->brand,
            'model' => $this->model,
            'serial_number' => $this->serial_number,

            // Technical Specifications
            'specifications' => [
                'processor' => $this->processor,
                'ram' => $this->ram,
                'storage' => $this->storage,
                'os' => $this->os,
                'ip_address' => $this->ip_address,
                'mac_address' => $this->mac_address,
            ],

            // Location
            'location' => [
                'id' => $this->location_id,
                'name' => $this->location?->location_name,
            ],

            // Purchase Information
            'purchase_date' => $this->purchase_date?->format('Y-m-d'),
            'purchase_date_formatted' => $this->purchase_date?->format('d/m/Y'),
            'purchase_price' => $this->purchase_price,
            'purchase_price_formatted' => $this->purchase_price ? 'Rp ' . number_format($this->purchase_price, 0, ',', '.') : '-',
            'warranty_expiry' => $this->warranty_expiry?->format('Y-m-d'),
            'warranty_expiry_formatted' => $this->warranty_expiry?->format('d/m/Y'),
            'warranty_status' => $this->warranty_expiry ? ($this->warranty_expiry->isFuture() ? 'active' : 'expired') : 'none',
            'end_of_life' => $this->end_of_life?->format('Y-m-d'),
            'end_of_life_formatted' => $this->end_of_life?->format('d/m/Y'),

            // Condition & Status
            'condition' => $this->condition,
            'status' => $this->status,

            // Assignments & Ownership
            'current_assignment' => $this->whenLoaded('currentAssignment', function () {
                if (!$this->currentAssignment) return null;
                return [
                    'id' => $this->currentAssignment->id,
                    'employee' => [
                        'id' => $this->currentAssignment->employee?->id,
                        'name' => $this->currentAssignment->employee?->name,
                        'nup' => $this->currentAssignment->employee?->nup,
                        'division' => $this->currentAssignment->employee?->division,
                        'position' => $this->currentAssignment->employee?->position,
                        'phone' => $this->currentAssignment->employee?->phone,
                    ],
                    'assigned_at' => $this->currentAssignment->assigned_at?->format('d/m/Y H:i'),
                    'notes' => $this->currentAssignment->notes,
                ];
            }),

            'assignments' => $this->whenLoaded('assignments', function () {
                return $this->assignments->map(fn($a) => [
                    'id' => $a->id,
                    'employee_name' => $a->employee?->name ?? 'Pegawai',
                    'employee_nup' => $a->employee?->nup,
                    'assigned_by_name' => $a->assignedBy?->name ?? 'Admin IT',
                    'assigned_at' => $a->assigned_at?->format('d/m/Y H:i'),
                    'returned_at' => $a->returned_at?->format('d/m/Y H:i'),
                    'is_current' => empty($a->returned_at),
                    'notes' => $a->notes,
                ]);
            }),

            // Attachments
            'attachments' => $this->whenLoaded('attachments', function () {
                return $this->attachments->map(fn($att) => [
                    'id' => $att->id,
                    'file_name' => $att->file_name,
                    'file_path' => $att->file_path ? asset('storage/' . $att->file_path) : '#',
                    'file_type' => $att->file_type,
                    'file_size' => $att->file_size ? round($att->file_size / 1024, 1) . ' KB' : '-',
                    'created_at' => $att->created_at?->format('d/m/Y H:i'),
                ]);
            }),

            // Ticket Assets / Related Incidents
            'tickets' => $this->whenLoaded('ticketAssets', function () {
                return $this->ticketAssets->map(fn($ta) => [
                    'id' => $ta->ticket?->id,
                    'ticket_number' => $ta->ticket?->ticket_number,
                    'title' => $ta->ticket?->title,
                    'ticket_type' => $ta->ticket?->ticket_type,
                    'status' => $ta->ticket?->status,
                    'priority' => $ta->ticket?->priority,
                    'relation_type' => $ta->relation_type,
                    'creator_name' => $ta->ticket?->creator?->name,
                    'created_at' => $ta->ticket?->created_at?->format('d/m/Y H:i'),
                ]);
            }),

            // Additional Information
            'notes' => $this->notes,
            'asset_category_id' => $this->asset_category_id,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
