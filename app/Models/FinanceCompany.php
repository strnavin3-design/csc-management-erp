<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinanceCompany extends Model
{
    protected $fillable = [
        'code', 'name', 'contact_person', 'phone', 'email',
        'commission_percent', 'payable_account_id', 'address', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'commission_percent' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function payableAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'payable_account_id');
    }

    public function collections(): HasMany
    {
        return $this->hasMany(FinanceCollection::class);
    }

    public function pendingPayable(?int $branchId = null): string
    {
        $collected = $this->collections()
            ->where('entry_kind', 'collection')
            ->where('status', 'posted')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->sum('amount');

        $remitted = $this->collections()
            ->where('entry_kind', 'remittance')
            ->where('status', 'posted')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->sum('amount');

        return Money::sub($collected, $remitted);
    }
}
