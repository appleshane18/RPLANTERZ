<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $primaryKey = 'loan_id';

    public $timestamps = false;

    public function getRouteKeyName(): string
    {
        return 'loan_id';
    }

    protected $fillable = [
        'lender_name',
        'principal_amount',
        'interest_rate',
        'term_months',
        'monthly_amortization',
        'balance_remaining',
        'acquisition_date',
        'status',
    ];

    protected $casts = [
        'principal_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'monthly_amortization' => 'decimal:2',
        'balance_remaining' => 'decimal:2',
        'acquisition_date' => 'date',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(LoanPayment::class, 'loan_id');
    }
}
