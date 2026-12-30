<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'loan_no', 'branch_id', 'customer_id', 'loan_product_id',
        'disbursement_transaction_id', 'bank_account_id', 'principal_amount',
        'interest_type', 'annual_interest_rate', 'tenure_months',
        'processing_fee', 'emi_amount', 'total_interest', 'total_payable',
        'principal_paid', 'interest_paid', 'penalty_paid', 'disbursement_mode',
        'application_date', 'disbursed_date', 'first_emi_date',
        'guarantor_name', 'guarantor_phone', 'purpose', 'status', 'remarks',
        'approved_by', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'principal_amount' => 'decimal:2',
            'annual_interest_rate' => 'decimal:2',
            'processing_fee' => 'decimal:2',
            'emi_amount' => 'decimal:2',
            'total_interest' => 'decimal:2',
            'total_payable' => 'decimal:2',
            'principal_paid' => 'decimal:2',
            'interest_paid' => 'decimal:2',
            'penalty_paid' => 'decimal:2',
            'application_date' => 'date',
            'disbursed_date' => 'date',
            'first_emi_date' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(LoanProduct::class, 'loan_product_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(LoanSchedule::class)->orderBy('installment_no');
    }

    public function repayments(): HasMany
    {
        return $this->hasMany(LoanRepayment::class)->orderByDesc('payment_date')->orderByDesc('id');
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getOutstandingPrincipalAttribute(): string
    {
        $rem = Money::sub($this->principal_amount, $this->principal_paid);

        return Money::cmp($rem, '0') < 0 ? '0.00' : $rem;
    }

    public function getTotalOutstandingAttribute(): string
    {
        $paid = Money::add($this->principal_paid, $this->interest_paid);
        $rem = Money::sub($this->total_payable, $paid);

        return Money::cmp($rem, '0') < 0 ? '0.00' : $rem;
    }
}
