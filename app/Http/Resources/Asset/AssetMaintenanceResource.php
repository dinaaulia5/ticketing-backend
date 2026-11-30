<?php

namespace App\Http\Resources\Asset;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssetMaintenanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'asset' => [
                'id' => $this->asset?->id,
                'asset_code' => $this->asset?->asset_code,
                'name' => $this->asset?->name,
                'brand' => $this->asset?->brand,
                'model' => $this->asset?->model,
                'status' => $this->asset?->status,
            ],
            'ticket' => $this->ticket ? [
                'id' => $this->ticket->id,
                'ticket_number' => $this->ticket->ticket_number,
                'title' => $this->ticket->title,
            ] : null,
            'performed_by' => $this->performedBy ? [
                'id' => $this->performedBy->id,
                'name' => $this->performedBy->name,
            ] : null,
            'maintenance_type' => $this->maintenance_type ?? 'corrective',
            'title' => $this->title,
            'description' => $this->description,
            'vendor_name' => $this->vendor_name,
            'cost' => (float) ($this->cost ?? 0),
            'cost_formatted' => 'Rp ' . number_format((float) ($this->cost ?? 0), 0, ',', '.'),
            'start_date' => $this->start_date?->format('Y-m-d'),
            'completion_date' => $this->completion_date?->format('Y-m-d'),
            'status' => $this->status ?? 'in_progress',
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
