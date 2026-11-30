<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'auth_id' => $this->auth_id,
            'nup' => $this->nup,
            'division' => $this->division,
            'position' => $this->position,
            'departement_code' => $this->departement_code,
            'employee_status' => $this->employee_status,
            'has_account' => $this->user !== null,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
