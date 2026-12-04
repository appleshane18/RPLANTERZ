<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransfer extends Model
{
    protected $primaryKey = 'transfer_id';

    public $timestamps = false;

    public function getRouteKeyName(): string
    {
        return 'transfer_id';
    }

    protected $fillable = [
        'product_id',
        'source_branch_id',
        'destination_branch_id',
        'requested_by',
        'received_by',
        'quantity_sent',
        'quantity_received',
        'discrepancy_quantity',
        'discrepancy_reason',
        'status',
        'transfer_date',
        'received_date',
    ];

    protected $casts = [
        'transfer_date' => 'datetime',
        'received_date' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function sourceBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'source_branch_id');
    }

    public function destinationBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'destination_branch_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function referenceCode(): string
    {
        return 'TRF-'.str_pad((string) $this->transfer_id, 6, '0', STR_PAD_LEFT);
    }
}
