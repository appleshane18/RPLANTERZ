<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryAdjustment extends Model
{
    protected $table = 'inventory_adjustments';

    protected $primaryKey = 'adjustment_id';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'branch_id',
        'batch_id',
        'adjusted_by',
        'quantity',
        'loss_value',
        'reason',
        'adjustment_date',
    ];

    protected $casts = [
        'loss_value' => 'decimal:2',
        'adjustment_date' => 'date',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'batch_id');
    }

    public function adjustedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adjusted_by');
    }
}
