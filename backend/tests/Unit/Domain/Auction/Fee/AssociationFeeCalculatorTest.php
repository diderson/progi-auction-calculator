<?php

namespace App\Tests\Unit\Domain\Auction\Fee;

use App\Domain\Auction\Fee\AssociationFeeCalculator;
use App\Entity\VehicleType;
use PHPUnit\Framework\TestCase;

final class AssociationFeeCalculatorTest extends TestCase
{
    private function tiers(): array
    {
        return [
            ['min' => 1, 'max' => 500, 'fee' => 5],
            ['min' => 501, 'max' => 1000, 'fee' => 10],
            ['min' => 1001, 'max' => 3000, 'fee' => 15],
            ['min' => 3001, 'max' => null, 'fee' => 20],
        ];
    }

    public function test_fee_tier_1_to_500(): void
    {
        $calc = new AssociationFeeCalculator($this->tiers());
        $type = new VehicleType();

        self::assertSame(5.0, $calc->compute(398.00, $type));
    }

    public function test_fee_tier_501_to_1000(): void
    {
        $calc = new AssociationFeeCalculator($this->tiers());
        $type = new VehicleType();

        self::assertSame(10.0, $calc->compute(501.00, $type));
    }

    public function test_fee_tier_over_3000(): void
    {
        $calc = new AssociationFeeCalculator($this->tiers());
        $type = new VehicleType();

        self::assertSame(20.0, $calc->compute(1000000.00, $type));
    }
}
