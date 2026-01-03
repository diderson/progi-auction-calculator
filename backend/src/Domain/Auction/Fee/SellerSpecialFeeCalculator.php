<?php

namespace App\Domain\Auction\Fee;

use App\Entity\VehicleType;
use App\Domain\Auction\Fee\FeeCode;

final class SellerSpecialFeeCalculator implements FeeCalculatorInterface
{
    public function code(): FeeCode { return FeeCode::SELLER_SPECIAL; }

    public function compute(float $basePrice, VehicleType $vehicleType): float
    {
        return $basePrice * ($vehicleType->getSellerSpecialPercent() / 100);
    }
}
