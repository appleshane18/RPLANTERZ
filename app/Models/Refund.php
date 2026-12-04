<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Refund extends Model
{
    protected $primaryKey = 'refund_id';

    public $timestamps = false;

    public function getRouteKeyName(): string
    {
        return 'refund_id';
    }

    protected $fillable = [
        'transaction_id',
        'processed_by',
        'approved_by',
        'total_refund_amount',
        'reason',
        'return_condition',
        'is_approved',
        'refund_date',
    ];

    protected $casts = [
        'total_refund_amount' => 'decimal:2',
        'is_approved' => 'boolean',
        'refund_date' => 'datetime',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(SalesTransaction::class, 'transaction_id');
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function details(): HasMany
    {
        return $this->hasMany(RefundDetail::class, 'refund_id');
    }
}
