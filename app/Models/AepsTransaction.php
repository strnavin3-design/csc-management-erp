<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AepsTransaction extends Model
{
    use BelongsToBranch;

    // COMPLIANCE: Manual record keeping ONLY. Never store biometrics, PINs, OTPs, or full Aadhaar.
    protected $fillable = [
        'reference_no', 'branch_id', 'customer_id', 'bank_account_id',
        'financial_transaction_id', 'transaction_date', 'customer_name',
        'customer_phone', 'aadhaar_last4', 'bank_name', 'transaction_type',
        'rrn_utr', 'amount', 'customer_fee', 'commission_earned',
        'status', 'remarks', 'operator_id',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'amount' => 'decimal:2',
            'customer_fee' => 'decimal:2',
            'commission_earned' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function financialTransaction(): BelongsTo
    {
        return $this->belongsTo(FinancialTransaction::class);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }
}
