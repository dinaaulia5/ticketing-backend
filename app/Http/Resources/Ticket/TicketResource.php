<?php

namespace App\Http\Resources\Ticket;

use App\Http\Resources\Master\CategoryResource;
use App\Http\Resources\Master\SubsystemResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ticket_number' => $this->ticket_number,
            'user_id' => $this->user_id,
            'created_by' => $this->created_by,
            'ticket_type' => $this->ticket_type,
            'category_id' => $this->category_id,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'subsystem_id' => $this->subsystem_id,
            'subsystem' => new SubsystemResource($this->whenLoaded('subsystem')),

            'attachments' => $this->whenLoaded('attachments', function () {
                return $this->attachments->map(function ($attachment) {
                    return (new TicketAttachmentResource($attachment))->resolve();
                })->values();
            }),

            'histories' => $this->whenLoaded('histories', function () {
                return $this->histories->map(function ($histories) {
                    return (new TicketHistoryResource($histories))->resolve();
                })->values();
            }),

            'comments' => $this->whenLoaded('comments', function () {
                return $this->comments->map(function ($comments) {
                    return (new TicketCommentResource($comments))->resolve();
                })->values();
            }),

            'assignments' => $this->whenLoaded('assignments', function () {
                return $this->assignments->map(function ($assignment) {
                    return [
                        'id' => $assignment->id,
                        'ticket_id' => $assignment->ticket_id,
                        'technician_id' => $assignment->technician_id,
                        'technician' => $assignment->technician ? [
                            'id' => $assignment->technician->id,
                            'name' => $assignment->technician->name,
                            'email' => $assignment->technician->email,
                            'employee' => $assignment->technician->employee ? [
                                'nup' => $assignment->technician->employee->nup,
                                'position' => $assignment->technician->employee->position,
                                'department' => $assignment->technician->employee->division ?? $assignment->technician->employee->departement_code ?? null,
                            ] : null,
                        ] : null,
                        'assigner' => $assignment->assigner ? [
                            'id' => $assignment->assigner->id,
                            'name' => $assignment->assigner->name,
                        ] : null,
                        'assignment_role' => $assignment->assignment_role,
                        'assigned_at' => $assignment->assigned_at?->toISOString(),
                        'unassigned_at' => $assignment->unassigned_at?->toISOString(),
                        'notes' => $assignment->notes,
                    ];
                })->values();
            }),

            'service_request' => $this->whenLoaded('serviceRequest'),

            'sla_tracking' => $this->whenLoaded('slaTracking', function () {
                return [
                    'id' => $this->slaTracking->id,
                    'sla_policy_id' => $this->slaTracking->sla_policy_id,
                    'policy' => $this->slaTracking->policy ? [
                        'id' => $this->slaTracking->policy->id,
                        'name' => $this->slaTracking->policy->name,
                        'priority' => $this->slaTracking->policy->priority,
                        'response_time' => $this->slaTracking->policy->response_time,
                        'resolution_time' => $this->slaTracking->policy->resolution_time,
                    ] : null,
                    'start_time' => $this->slaTracking->start_time?->toISOString(),
                    'due_time' => $this->slaTracking->due_time?->toISOString(),
                    'resolved_time' => $this->slaTracking->resolved_time?->toISOString(),
                    'status' => $this->slaTracking->status,
                ];
            }),

            'assets' => $this->whenLoaded('assets', function () {
                return $this->assets->map(function ($asset) {
                    return [
                        'id' => $asset->id,
                        'asset_code' => $asset->asset_code,
                        'name' => $asset->name,
                        'brand' => $asset->brand,
                        'model' => $asset->model,
                        'serial_number' => $asset->serial_number,
                        'status' => $asset->status,
                        'condition' => $asset->condition,
                        'pivot' => [
                            'relation_type' => $asset->pivot->relation_type,
                            'notes' => $asset->pivot->notes,
                        ],
                    ];
                })->values();
            }),

            'title' => $this->title,
            'description' => $this->description,
            'impact' => $this->impact,
            'urgency' => $this->urgency,
            'priority' => $this->priority,
            'status' => $this->status,
            'source' => $this->source,

            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                    'employee' => $this->user->employee ? [
                        'id' => $this->user->employee->id,
                        'nup' => $this->user->employee->nup,
                        'department' => $this->user->employee->division ?? $this->user->employee->departement_code ?? null,
                        'position' => $this->user->employee->position ?? null,
                    ] : null,
                ];
            }),

            'creator' => $this->whenLoaded('creator', function () {
                return [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                    'employee' => $this->creator->employee ? [
                        'id' => $this->creator->employee->id,
                        'nup' => $this->creator->employee->nup,
                        'department' => $this->creator->employee->division ?? $this->creator->employee->departement_code ?? null,
                        'position' => $this->creator->employee->position ?? null,
                    ] : null,
                ];
            }),

            'closed_at' => $this->closed_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
