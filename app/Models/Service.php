<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'service_category_id', 'code', 'name', 'govt_fee', 'service_fee',
        'uses_wallet', 'turnaround_days', 'required_documents', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'govt_fee' => 'decimal:2',
            'service_fee' => 'decimal:2',
            'uses_wallet' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }
}
