<?php

namespace App\Models\Ticket;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketSlaTracking extends Model
{
    use HasUuids;

    protected $table = 'ticket_sla_tracking';

    protected $fillable = [
        'ticket_id',
        'sla_policy_id',
        'start_time',
        'due_time',
        'resolved_time',
        'status',
        'paused_at',
        'total_paused_seconds',
        'near_breach_notified_at',
        'breached_notified_at',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'due_time' => 'datetime',
            'resolved_time' => 'datetime',
            'paused_at' => 'datetime',
            'total_paused_seconds' => 'integer',
            'near_breach_notified_at' => 'datetime',
            'breached_notified_at' => 'datetime',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function policy(): BelongsTo
    {
        return $this->belongsTo(SlaPolicy::class, 'sla_policy_id');
    }

    /**
     * Cek apakah tracking ini sudah melewati batas waktu (breached).
     */
    public function isBreached(): bool
    {
        if ($this->resolved_time) {
            return $this->resolved_time->gt($this->due_time);
        }

        return now()->gt($this->due_time);
    }
}
