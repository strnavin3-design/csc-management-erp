<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    protected $fillable = [
        'code', 'name', 'type', 'subtype', 'parent_id',
        'branch_id', 'is_system', 'allow_manual_journal', 'is_active', 'description',
    ];

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
            'allow_manual_journal' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Account::class, 'parent_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function journalLines(): HasMany
    {
        return $this->hasMany(JournalLine::class);
    }

    /**
     * Debit-normal accounts: asset, expense
     * Credit-normal accounts: liability, equity, income
     */
    public function isDebitNormal(): bool
    {
        return in_array($this->type, ['asset', 'expense'], true);
    }

    public function balance(?int $branchId = null, ?string $asOfDate = null): string
    {
        $query = $this->journalLines()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->when($branchId, fn ($q) => $q->where('journal_lines.branch_id', $branchId))
            ->when($asOfDate, fn ($q) => $q->whereDate('journal_entries.entry_date', '<=', $asOfDate));

        $sums = $query->selectRaw('COALESCE(SUM(journal_lines.debit), 0) as total_debit, COALESCE(SUM(journal_lines.credit), 0) as total_credit')->first();

        $debit = Money::normalize($sums->total_debit ?? '0');
        $credit = Money::normalize($sums->total_credit ?? '0');

        return $this->isDebitNormal()
            ? Money::sub($debit, $credit)
            : Money::sub($credit, $debit);
    }
}
