<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductBatch extends Model
{
    protected $table = 'products_batches';

    protected $primaryKey = 'batch_id';

    public $timestamps = false;

    public function getRouteKeyName(): string
    {
        return 'batch_id';
    }

    protected $fillable = [
        'product_id',
        'branch_id',
        'batch_name',
        'supplier_name',
        'payment_method',
        'quantity_received',
        'quantity_remaining',
        'unit_cost',
        'date_received',
        'expiry_date',
    ];

    protected $casts = [
        'unit_cost' => 'decimal:2',
        'date_received' => 'date',
        'expiry_date' => 'date',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function journalEntry(): HasOne
    {
        return $this->hasOne(JournalEntry::class, 'batch_id');
    }
}
