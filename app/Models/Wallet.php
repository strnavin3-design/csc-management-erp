<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'branch_id', 'account_id', 'name', 'provider', 'wallet_code',
        'low_balance_threshold', 'is_active', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'low_balance_threshold' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function glAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(WalletLedgerEntry::class)->orderByDesc('entry_date')->orderByDesc('id');
    }

    public function currentBalance(): string
    {
        $last = $this->hasMany(WalletLedgerEntry::class)
            ->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->value('running_balance');

        return Money::normalize($last ?? '0');
    }

    public function isLowBalance(): bool
    {
        return Money::cmp($this->currentBalance(), $this->low_balance_threshold) <= 0;
    }
}
