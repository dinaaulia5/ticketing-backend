<?php

namespace App\Models\Ticket;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SlaPolicy extends Model
{
    use HasUuids;

    protected $table = 'sla_policies';

    protected $fillable = [
        'name',
        'description',
        'priority',
        'response_time',
        'resolution_time',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'response_time' => 'integer',
            'resolution_time' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function trackings(): HasMany
    {
        return $this->hasMany(TicketSlaTracking::class, 'sla_policy_id');
    }
}
