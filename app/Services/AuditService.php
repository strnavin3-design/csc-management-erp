<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Support\BranchContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    /**
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public static function log(
        string $action,
        string $module,
        string $description,
        ?Model $auditable = null,
        ?string $referenceNo = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $branchId = null,
        ?int $userId = null
    ): AuditLog {
        $request = app()->bound('request') ? request() : null;

        return AuditLog::query()->create([
            'user_id' => $userId ?? Auth::id(),
            'branch_id' => $branchId ?? ($auditable && isset($auditable->branch_id) ? $auditable->branch_id : BranchContext::activeBranchId()),
            'action' => $action,
            'module' => $module,
            'auditable_type' => $auditable ? get_class($auditable) : null,
            'auditable_id' => $auditable?->getKey(),
            'reference_no' => $referenceNo,
            'description' => $description,
            'old_values' => self::sanitize($oldValues),
            'new_values' => self::sanitize($newValues),
            'ip_address' => $request?->ip(),
            'user_agent' => $request ? mb_substr((string) $request->userAgent(), 0, 490) : null,
            'created_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>|null
     */
    private static function sanitize(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        $redact = array_merge(
            ['password', 'remember_token', 'secret', 'token'],
            config('csc.forbidden_keys', [])
        );

        $clean = [];
        foreach ($values as $k => $v) {
            if (in_array(strtolower((string) $k), $redact, true)) {
                $clean[$k] = '[REDACTED]';
            } elseif (is_array($v)) {
                $clean[$k] = self::sanitize($v);
            } else {
                $clean[$k] = $v;
            }
        }

        return $clean;
    }
}
