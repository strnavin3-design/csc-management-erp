<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceCollection extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'collection_no', 'branch_id', 'finance_company_id', 'customer_id',
        'financial_transaction_id', 'bank_account_id', 'entry_kind',
        'collection_date', 'borrower_name', 'borrower_phone', 'loan_account_no',
        'amount', 'commission_amount', 'payment_mode', 'reference_utr',
        'remarks', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'collection_date' => 'date',
            'amount' => 'decimal:2',
            'commission_amount' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(FinanceCompany::class, 'finance_company_id');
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
