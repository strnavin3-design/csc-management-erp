<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanProduct extends Model
{
    protected $fillable = [
        'code', 'name', 'interest_type', 'annual_interest_rate',
        'processing_fee_percent', 'late_fee_percent', 'min_amount',
        'max_amount', 'default_tenure_months', 'is_active', 'description',
    ];

    protected function casts(): array
    {
        return [
            'annual_interest_rate' => 'decimal:2',
            'processing_fee_percent' => 'decimal:2',
            'late_fee_percent' => 'decimal:2',
            'min_amount' => 'decimal:2',
            'max_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
