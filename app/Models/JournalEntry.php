<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JournalEntry extends Model
{
    protected $primaryKey = 'entry_id';

    public $timestamps = false;

    protected $fillable = [
        'transaction_id',
        'expense_id',
        'adjustment_id',
        'asset_id',
        'loan_id',
        'loan_payment_id',
        'payment_id',
        'refund_id',
        'batch_id',
        'entry_number',
        'entry_date',
        'description',
    ];

    protected $casts = [
        'entry_date' => 'date',
    ];

    public function salesTransaction(): BelongsTo
    {
        return $this->belongsTo(SalesTransaction::class, 'transaction_id');
    }

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class, 'expense_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'batch_id');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(JournalEntryLine::class, 'entry_id');
    }
}
