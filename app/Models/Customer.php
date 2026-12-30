<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'customer_code', 'branch_id', 'full_name', 'guardian_name', 'phone',
        'alt_phone', 'email', 'date_of_birth', 'gender', 'address',
        'village_city', 'district', 'state', 'pincode', 'aadhaar_last4',
        'pan_masked', 'occupation', 'kyc_status', 'is_active', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CustomerDocument::class);
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(CustomerLedgerEntry::class)->orderBy('entry_date')->orderBy('id');
    }

    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function aepsTransactions(): HasMany
    {
        return $this->hasMany(AepsTransaction::class);
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function currentBalance(): string
    {
        $last = $this->hasMany(CustomerLedgerEntry::class)
            ->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->value('running_balance');

        return Money::normalize($last ?? '0');
    }
}
