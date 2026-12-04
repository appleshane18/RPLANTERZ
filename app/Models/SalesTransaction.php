<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SalesTransaction extends Model
{
    protected $primaryKey = 'transaction_id';

    public $timestamps = false;

    public function getRouteKeyName(): string
    {
        return 'transaction_id';
    }

    protected $fillable = [
        'cashier_id',
        'branch_id',
        'receipt_number',
        'subtotal_amount',
        'discount_amount',
        'total_amount',
        'cash_tendered',
        'change_amount',
        'payment_method',
        'sync_status',
        'transaction_date',
    ];

    protected $casts = [
        'subtotal_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'cash_tendered' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'transaction_date' => 'datetime',
    ];

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SalesItem::class, 'transaction_id');
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class, 'transaction_id');
    }

    public function receivable(): HasOne
    {
        return $this->hasOne(AccountsReceivable::class, 'transaction_id');
    }
}
