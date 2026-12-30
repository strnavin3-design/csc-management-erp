<?php

namespace App\Services;

use App\Support\Money;
use Carbon\Carbon;

class LoanCalculator
{
    /**
     * Calculate EMI summary and full amortization schedule with exact paisa reconciliation.
     *
     * @return array{
     *   emi_amount: string,
     *   total_interest: string,
     *   total_payable: string,
     *   processing_fee: string,
     *   schedules: array<int, array<string, mixed>>
     * }
     */
    public static function calculate(
        string|int|float $principal,
        string|int|float $annualRatePercent,
        int $tenureMonths,
        string $interestType = 'reducing',
        string|int|float $processingFeePercent = 0,
        ?string $firstEmiDate = null
    ): array {
        $principalStr = Money::normalize($principal);
        $rate = (float) $annualRatePercent;
        $tenure = max(1, $tenureMonths);
        $startDate = $firstEmiDate ? Carbon::parse($firstEmiDate) : now()->addMonth();

        $processingFee = bcdiv(bcmul($principalStr, Money::normalize($processingFeePercent), 6), '100', 2);

        $schedules = [];
        $totalInterest = '0.00';

        if ($interestType === 'flat') {
            $years = $tenure / 12;
            $rawTotalInterest = Money::normalize(((float) $principalStr * $rate * $years) / 100);
            $monthlyPrincipal = bcdiv($principalStr, (string) $tenure, 2);
            $monthlyInterest = bcdiv($rawTotalInterest, (string) $tenure, 2);

            $remainingPrincipal = $principalStr;
            $remainingInterest = $rawTotalInterest;

            for ($i = 1; $i <= $tenure; $i++) {
                $isLast = ($i === $tenure);
                $pComp = $isLast ? $remainingPrincipal : $monthlyPrincipal;
                $iComp = $isLast ? $remainingInterest : $monthlyInterest;
                $emi = Money::add($pComp, $iComp);
                $closing = Money::sub($remainingPrincipal, $pComp);

                $schedules[] = [
                    'installment_no' => $i,
                    'due_date' => $startDate->copy()->addMonths($i - 1)->toDateString(),
                    'opening_principal' => $remainingPrincipal,
                    'principal_component' => $pComp,
                    'interest_component' => $iComp,
                    'emi_amount' => $emi,
                    'closing_principal' => Money::cmp($closing, '0') < 0 ? '0.00' : $closing,
                ];

                $remainingPrincipal = Money::cmp($closing, '0') < 0 ? '0.00' : $closing;
                $remainingInterest = Money::sub($remainingInterest, $iComp);
                $totalInterest = Money::add($totalInterest, $iComp);
            }

            $emiDisplay = $schedules[0]['emi_amount'];
        } else {
            // Reducing balance standard EMI formula
            $monthlyRate = ($rate / 12) / 100;
            if ($monthlyRate > 0) {
                $factor = pow(1 + $monthlyRate, $tenure);
                $emiFloat = ((float) $principalStr * $monthlyRate * $factor) / ($factor - 1);
                $emiFixed = Money::normalize($emiFloat);
            } else {
                $emiFixed = bcdiv($principalStr, (string) $tenure, 2);
            }

            $remainingPrincipal = $principalStr;

            for ($i = 1; $i <= $tenure; $i++) {
                $isLast = ($i === $tenure);
                $iComp = $monthlyRate > 0
                    ? Money::normalize((float) $remainingPrincipal * $monthlyRate)
                    : '0.00';

                if ($isLast) {
                    $pComp = $remainingPrincipal;
                    $emi = Money::add($pComp, $iComp);
                } else {
                    $pComp = Money::sub($emiFixed, $iComp);
                    if (Money::cmp($pComp, $remainingPrincipal) > 0) {
                        $pComp = $remainingPrincipal;
                    }
                    $emi = Money::add($pComp, $iComp);
                }

                $closing = Money::sub($remainingPrincipal, $pComp);

                $schedules[] = [
                    'installment_no' => $i,
                    'due_date' => $startDate->copy()->addMonths($i - 1)->toDateString(),
                    'opening_principal' => $remainingPrincipal,
                    'principal_component' => $pComp,
                    'interest_component' => $iComp,
                    'emi_amount' => $emi,
                    'closing_principal' => Money::cmp($closing, '0') < 0 ? '0.00' : $closing,
                ];

                $remainingPrincipal = Money::cmp($closing, '0') < 0 ? '0.00' : $closing;
                $totalInterest = Money::add($totalInterest, $iComp);
            }

            $emiDisplay = $emiFixed;
        }

        return [
            'emi_amount' => $emiDisplay,
            'total_interest' => $totalInterest,
            'total_payable' => Money::add($principalStr, $totalInterest),
            'processing_fee' => $processingFee,
            'schedules' => $schedules,
        ];
    }
}
