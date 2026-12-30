<?php

namespace Tests\Unit;

use App\Services\LoanCalculator;
use App\Support\Money;
use PHPUnit\Framework\TestCase;

class LoanCalculatorTest extends TestCase
{
    public function test_reducing_balance_schedule_reconciles_principal_exactly(): void
    {
        $calc = LoanCalculator::calculate('50000', '18', 12, 'reducing', '1.5', '2027-01-01');

        $this->assertCount(12, $calc['schedules']);
        $this->assertSame('750.00', $calc['processing_fee']);

        $principalSum = '0.00';
        $interestSum = '0.00';
        foreach ($calc['schedules'] as $s) {
            $principalSum = Money::add($principalSum, $s['principal_component']);
            $interestSum = Money::add($interestSum, $s['interest_component']);
        }

        $this->assertSame('50000.00', $principalSum);
        $this->assertSame($calc['total_interest'], $interestSum);
        $this->assertSame('0.00', end($calc['schedules'])['closing_principal']);
    }

    public function test_flat_rate_schedule_reconciles_principal_and_interest_exactly(): void
    {
        $calc = LoanCalculator::calculate('24000', '12', 12, 'flat', '1', '2027-01-01');

        $this->assertCount(12, $calc['schedules']);
        $this->assertSame('240.00', $calc['processing_fee']);
        $this->assertSame('2880.00', $calc['total_interest']);
        $this->assertSame('26880.00', $calc['total_payable']);

        $principalSum = '0.00';
        foreach ($calc['schedules'] as $s) {
            $principalSum = Money::add($principalSum, $s['principal_component']);
        }
        $this->assertSame('24000.00', $principalSum);
    }

    public function test_indian_currency_formatting_and_bcmath_precision(): void
    {
        $this->assertSame('₹1,23,456.78', Money::format('123456.78'));
        $this->assertSame('0.30', Money::add('0.10', '0.20'));
        $this->assertTrue(Money::equals('100', '100.00'));
    }
}
