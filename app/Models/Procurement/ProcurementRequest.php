<?php

namespace App\Models\Procurement;

use App\Models\Ticket\Ticket;
use App\Models\User;
use App\Traits\HasFilter;
use App\Traits\HasSorting;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProcurementRequest extends Model
{
    use HasUuids, HasFilter, HasSorting;

    protected $table = 'procurement_requests';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ticket_id',
        'request_number',
        'title',
        'description',
        'status',
        'requested_by',
    ];

    protected $searchable = [
        'request_number',
        'title',
        'description',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function ($request) {
            if (empty($request->request_number)) {
                $prefix = 'PRQ-' . date('Ym') . '-';
                $latest = static::where('request_number', 'like', $prefix . '%')
                    ->orderByDesc('request_number')
                    ->first();
                $nextNumber = 1;
                if ($latest && preg_match('/' . preg_quote($prefix, '/') . '(\d+)/', $latest->request_number, $matches)) {
                    $nextNumber = intval($matches[1]) + 1;
                }
                $request->request_number = $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id', 'id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by', 'id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class, 'procurement_request_id', 'id')->orderByDesc('created_at');
    }

    public function latestApproval(): HasOne
    {
        return $this->hasOne(Approval::class, 'procurement_request_id', 'id')
            ->orderByDesc('created_at');
    }
}
