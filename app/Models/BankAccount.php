<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankAccount extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'branch_id', 'account_id', 'bank_name', 'account_holder',
        'account_number', 'ifsc_code', 'branch_name', 'account_type',
        'opening_balance', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function glAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(BankTransaction::class);
    }

    public function currentBalance(): string
    {
        return $this->glAccount ? $this->glAccount->balance() : Money::normalize('0');
    }

    public function getMaskedNumberAttribute(): string
    {
        $len = strlen($this->account_number);
        if ($len <= 4) {
            return $this->account_number;
        }

        return str_repeat('•', max(4, $len - 4)) . substr($this->account_number, -4);
    }
}
