<?php

namespace App\Models\Ticket;

use App\Models\Asset\Asset;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketAsset extends Model
{
    use HasUuids;

    protected $table = 'ticket_assets';

    protected $fillable = [
        'ticket_id',
        'asset_id',
        'relation_type',
        'notes',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }
}
