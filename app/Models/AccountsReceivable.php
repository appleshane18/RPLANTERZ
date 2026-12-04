<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccountsReceivable extends Model
{
    protected $table = 'accounts_receivable';

    protected $primaryKey = 'receivable_id';

    public $timestamps = false;

    public function getRouteKeyName(): string
    {
        return 'receivable_id';
    }

    protected $fillable = [
        'transaction_id',
        'customer_name',
        'customer_contact',
        'total_amount_due',
        'balance_remaining',
        'due_date',
        'status',
    ];

    protected $casts = [
        'total_amount_due' => 'decimal:2',
        'balance_remaining' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(SalesTransaction::class, 'transaction_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ReceivablePayment::class, 'receivable_id');
    }
}
