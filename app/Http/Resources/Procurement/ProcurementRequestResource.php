<?php

namespace App\Http\Resources\Procurement;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProcurementRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'request_number' => $this->request_number,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status ?? 'pending',
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'created_at_formatted' => $this->created_at?->format('d M Y, H:i'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'ticket' => $this->ticket ? [
                'id' => $this->ticket->id,
                'ticket_number' => $this->ticket->ticket_number,
                'title' => $this->ticket->title,
            ] : null,
            'requested_by' => $this->requestedBy ? [
                'id' => $this->requestedBy->id,
                'name' => $this->requestedBy->name,
                'email' => $this->requestedBy->email,
            ] : null,
            'latest_approval' => $this->latestApproval ? new ApprovalResource($this->latestApproval) : null,
            'approvals' => ApprovalResource::collection($this->whenLoaded('approvals')),
        ];
    }
}
