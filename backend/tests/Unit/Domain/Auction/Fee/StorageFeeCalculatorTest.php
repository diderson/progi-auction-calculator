<?php

namespace App\Tests\Unit\Domain\Auction\Fee;

use App\Domain\Auction\Fee\StorageFeeCalculator;
use App\Entity\VehicleType;
use PHPUnit\Framework\TestCase;

final class StorageFeeCalculatorTest extends TestCase
{
    public function test_storage_fee_is_fixed(): void
    {
        $calc = new StorageFeeCalculator(100.0);
        $type = new VehicleType();

        self::assertSame(100.0, $calc->compute(1.0, $type));
        self::assertSame(100.0, $calc->compute(1000000.0, $type));
    }
}
