<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashClosing extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'closing_no', 'branch_id', 'closing_date', 'opening_balance',
        'total_inflow', 'total_outflow', 'expected_closing', 'physical_counted',
        'variance', 'status', 'remarks', 'manager_notes',
        'submitted_by', 'submitted_at', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'closing_date' => 'date',
            'opening_balance' => 'decimal:2',
            'total_inflow' => 'decimal:2',
            'total_outflow' => 'decimal:2',
            'expected_closing' => 'decimal:2',
            'physical_counted' => 'decimal:2',
            'variance' => 'decimal:2',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function denominations(): HasMany
    {
        return $this->hasMany(CashClosingDenomination::class)->orderByDesc('denomination');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
