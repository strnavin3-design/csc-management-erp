<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

final class ComplianceGuard
{
    /**
     * Reject any payload attempting to submit Aadhaar biometrics, PINs, OTPs, or full Aadhaar numbers.
     *
     * @param  array<string, mixed>  $data
     */
    public static function assertNoForbiddenSensitiveFields(array $data): void
    {
        $forbidden = config('csc.forbidden_keys', []);

        foreach ($data as $key => $value) {
            $normalized = strtolower((string) $key);
            if (in_array($normalized, $forbidden, true)) {
                throw ValidationException::withMessages([
                    $key => "Security Policy Violation: Storing '{$key}' (biometrics, PINs, OTPs, or full Aadhaar numbers) is strictly prohibited.",
                ]);
            }

            if (is_array($value)) {
                self::assertNoForbiddenSensitiveFields($value);
            }
        }
    }

    /**
     * Ensure any provided Aadhaar value is strictly the last 4 digits only.
     */
    public static function sanitizeAadhaarLast4(?string $input): ?string
    {
        if ($input === null || trim($input) === '') {
            return null;
        }

        $trimmed = trim($input);
        if (! preg_match('/^\d{4}$/', $trimmed)) {
            throw ValidationException::withMessages([
                'aadhaar_last4' => 'Only the last 4 digits of Aadhaar are permitted (never enter full Aadhaar number).',
            ]);
        }

        return $trimmed;
    }
}
