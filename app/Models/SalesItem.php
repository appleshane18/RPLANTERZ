<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesItem extends Model
{
    protected $primaryKey = 'item_id';

    public $timestamps = false;

    protected $fillable = [
        'transaction_id',
        'product_id',
        'batch_id',
        'quantity',
        'unit_price',
        'unit_cost_fifo',
        'subtotal',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'unit_cost_fifo' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(SalesTransaction::class, 'transaction_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'batch_id');
    }
}
