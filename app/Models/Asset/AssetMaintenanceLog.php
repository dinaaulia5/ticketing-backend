<?php

namespace App\Models\Asset;

use App\Models\Ticket\Ticket;
use App\Models\User;
use App\Traits\HasFilter;
use App\Traits\HasSorting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetMaintenanceLog extends Model
{
    use HasFilter, HasSorting;

    protected $table = 'asset_maintenance_logs';

    protected $fillable = [
        'asset_id',
        'ticket_id',
        'performed_by',
        'maintenance_type',
        'title',
        'description',
        'vendor_name',
        'cost',
        'start_date',
        'completion_date',
        'status',
    ];

    protected $searchable = [
        'title',
        'description',
        'vendor_name',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'completion_date' => 'date',
            'cost' => 'decimal:2',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id', 'id');
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id', 'id');
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by', 'id');
    }
}
