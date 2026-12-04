<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReceivablePayment extends Model
{
    protected $table = 'receivable_payments';

    protected $primaryKey = 'payment_id';

    public $timestamps = false;

    public function getRouteKeyName(): string
    {
        return 'payment_id';
    }

    protected $fillable = [
        'receivable_id',
        'acknowledged_by',
        'amount_paid',
        'payment_date',
        'reference_no',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function receivable(): BelongsTo
    {
        return $this->belongsTo(AccountsReceivable::class, 'receivable_id');
    }

    public function acknowledgedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }
}
