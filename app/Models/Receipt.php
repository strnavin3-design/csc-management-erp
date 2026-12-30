<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Receipt extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'receipt_no', 'branch_id', 'financial_transaction_id', 'customer_id',
        'receipt_type', 'payer_name', 'payer_phone', 'amount', 'payment_mode',
        'receipt_date', 'description', 'line_items', 'print_count',
        'last_printed_at', 'verification_code', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'receipt_date' => 'date',
            'line_items' => 'array',
            'last_printed_at' => 'datetime',
        ];
    }

    public function financialTransaction(): BelongsTo
    {
        return $this->belongsTo(FinancialTransaction::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
