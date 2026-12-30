<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashClosingDenomination extends Model
{
    protected $fillable = ['cash_closing_id', 'denomination', 'count', 'subtotal'];

    protected function casts(): array
    {
        return ['subtotal' => 'decimal:2'];
    }

    public function closing(): BelongsTo
    {
        return $this->belongsTo(CashClosing::class, 'cash_closing_id');
    }
}
