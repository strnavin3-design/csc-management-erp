<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'type', 'description'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = Cache::remember('csc_settings_all', 300, function () {
            return static::query()->get()->keyBy('key')->map(function (Setting $setting) {
                return match ($setting->type) {
                    'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
                    'integer' => (int) $setting->value,
                    'decimal' => (string) $setting->value,
                    'json' => json_decode((string) $setting->value, true),
                    default => $setting->value,
                };
            })->all();
        });

        return array_key_exists($key, $settings) ? $settings[$key] : $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general', string $type = 'string', ?string $description = null): void
    {
        $stored = match ($type) {
            'boolean' => $value ? '1' : '0',
            'json' => json_encode($value),
            default => (string) $value,
        };

        static::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $stored,
                'type' => $type,
                'description' => $description,
            ]
        );

        Cache::forget('csc_settings_all');
    }

    public static function flushCache(): void
    {
        Cache::forget('csc_settings_all');
    }
}
