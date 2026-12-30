<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanSchedule extends Model
{
    protected $fillable = [
        'loan_id', 'installment_no', 'due_date', 'opening_principal',
        'principal_component', 'interest_component', 'emi_amount',
        'closing_principal', 'paid_principal', 'paid_interest',
        'penalty_charged', 'paid_penalty', 'status', 'paid_date',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'paid_date' => 'date',
            'opening_principal' => 'decimal:2',
            'principal_component' => 'decimal:2',
            'interest_component' => 'decimal:2',
            'emi_amount' => 'decimal:2',
            'closing_principal' => 'decimal:2',
            'paid_principal' => 'decimal:2',
            'paid_interest' => 'decimal:2',
            'penalty_charged' => 'decimal:2',
            'paid_penalty' => 'decimal:2',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }
}
