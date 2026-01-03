<?php

namespace App\Tests\Unit\Domain\Auction\Fee;

use App\Domain\Auction\Fee\SellerSpecialFeeCalculator;
use App\Entity\VehicleType;
use PHPUnit\Framework\TestCase;

final class SellerSpecialFeeCalculatorTest extends TestCase
{
    public function test_ordinary_special_fee_is_2_percent(): void
    {
        $type = (new VehicleType())->setSellerSpecialPercent(2);
        $calc = new SellerSpecialFeeCalculator();

        self::assertSame(7.96, $calc->compute(398.00, $type));
    }

    public function test_luxury_special_fee_is_4_percent(): void
    {
        $type = (new VehicleType())->setSellerSpecialPercent(4);
        $calc = new SellerSpecialFeeCalculator();

        self::assertSame(72.0, $calc->compute(1800.00, $type));
    }
}
