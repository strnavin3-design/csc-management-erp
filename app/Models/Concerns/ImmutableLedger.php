<?php

namespace App\Models\Concerns;

use App\Exceptions\ImmutableRecordException;

trait ImmutableLedger
{
    protected static bool $allowControlledReversalUpdate = false;

    public static function bootImmutableLedger(): void
    {
        static::deleting(function ($model) {
            throw new ImmutableRecordException(
                class_basename($model) . ' records are immutable and cannot be deleted. Use a reversal transaction instead.'
            );
        });

        static::updating(function ($model) {
            if (static::$allowControlledReversalUpdate) {
                $allowedColumns = method_exists($model, 'reversalMutableColumns')
                    ? $model->reversalMutableColumns()
                    : ['status', 'reversal_reason', 'reversed_at', 'reversed_by', 'updated_at'];

                $dirty = array_keys($model->getDirty());
                $disallowed = array_diff($dirty, $allowedColumns);

                if (empty($disallowed)) {
                    return;
                }
            }

            throw new ImmutableRecordException(
                class_basename($model) . ' records are immutable once posted and cannot be modified. Use a reversal transaction instead.'
            );
        });
    }

    public static function runControlledReversalUpdate(callable $callback): mixed
    {
        static::$allowControlledReversalUpdate = true;
        try {
            return $callback();
        } finally {
            static::$allowControlledReversalUpdate = false;
        }
    }
}
