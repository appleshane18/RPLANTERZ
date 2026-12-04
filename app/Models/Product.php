<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $primaryKey = 'product_id';

    public $timestamps = false;

    public function getRouteKeyName(): string
    {
        return 'product_id';
    }

    protected $fillable = [
        'barcode',
        'name',
        'category',
        'cost_price',
        'selling_price',
        'markup_percentage',
        'unit_of_measure',
        'description',
        'image_url',
        'date_added',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'markup_percentage' => 'decimal:2',
        'date_added' => 'datetime',
    ];

    public function inventory(): HasMany
    {
        return $this->hasMany(Inventory::class, 'product_id');
    }

    public function batches(): HasMany
    {
        return $this->hasMany(ProductBatch::class, 'product_id');
    }

    public function salesItems(): HasMany
    {
        return $this->hasMany(SalesItem::class, 'product_id');
    }
}
