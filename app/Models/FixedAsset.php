<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FixedAsset extends Model
{
    protected $primaryKey = 'asset_id';

    public $timestamps = false;

    public function getRouteKeyName(): string
    {
        return 'asset_id';
    }

    protected $fillable = [
        'branch_id',
        'asset_name',
        'category',
        'acquisition_cost',
        'acquisition_date',
        'useful_life_years',
        'salvage_value',
        'monthly_depreciation',
        'accumulated_depreciation',
        'net_book_value',
        'status',
        'termination_date',
    ];

    protected $casts = [
        'acquisition_cost' => 'decimal:2',
        'salvage_value' => 'decimal:2',
        'monthly_depreciation' => 'decimal:2',
        'accumulated_depreciation' => 'decimal:2',
        'net_book_value' => 'decimal:2',
        'acquisition_date' => 'date',
        'termination_date' => 'date',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
