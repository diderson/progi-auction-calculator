<?php

namespace App\Tests\Unit\Domain\Auction\Fee;

use App\Domain\Auction\Fee\BuyerBaseFeeCalculator;
use App\Entity\VehicleType;
use PHPUnit\Framework\TestCase;

final class BuyerBaseFeeCalculatorTest extends TestCase
{
    public function test_ordinary_min_fee_is_applied(): void
    {
        $type = (new VehicleType())
            ->setBuyerFeePercent(10)
            ->setBuyerFeeMin(10)
            ->setBuyerFeeMax(50);

        $calc = new BuyerBaseFeeCalculator();

        self::assertSame(10.0, $calc->compute(57.00, $type)); // 10% = 5.7 -> min 10
    }

    public function test_ordinary_max_fee_is_applied(): void
    {
        $type = (new VehicleType())
            ->setBuyerFeePercent(10)
            ->setBuyerFeeMin(10)
            ->setBuyerFeeMax(50);

        $calc = new BuyerBaseFeeCalculator();

        self::assertSame(50.0, $calc->compute(501.00, $type)); // 10% = 50.1 -> max 50
    }

    public function test_normal_fee_when_between_min_and_max(): void
    {
        $type = (new VehicleType())
            ->setBuyerFeePercent(10)
            ->setBuyerFeeMin(10)
            ->setBuyerFeeMax(50);

        $calc = new BuyerBaseFeeCalculator();

        self::assertEqualsWithDelta(39.8, $calc->compute(398.00, $type), 0.00001);
    }
}
