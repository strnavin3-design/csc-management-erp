<?php

namespace App\Services;

use App\Models\ReferenceSequence;
use Illuminate\Support\Facades\DB;

class ReferenceGenerator
{
    public static function next(string $prefix, ?string $period = null, int $pad = 4): string
    {
        $prefix = strtoupper(trim($prefix));
        $period = $period ?? now()->format('Ymd');

        return DB::transaction(function () use ($prefix, $period, $pad) {
            $seq = ReferenceSequence::query()
                ->where('prefix', $prefix)
                ->where('period', $period)
                ->lockForUpdate()
                ->first();

            if (! $seq) {
                $seq = ReferenceSequence::query()->create([
                    'prefix' => $prefix,
                    'period' => $period,
                    'last_number' => 0,
                ]);
                $seq = ReferenceSequence::query()
                    ->whereKey($seq->id)
                    ->lockForUpdate()
                    ->first();
            }

            $nextNumber = $seq->last_number + 1;
            $seq->last_number = $nextNumber;
            $seq->save();

            return sprintf('%s-%s-%s', $prefix, $period, str_pad((string) $nextNumber, $pad, '0', STR_PAD_LEFT));
        });
    }
}
