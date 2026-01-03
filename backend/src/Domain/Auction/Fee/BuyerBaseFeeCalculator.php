<?php

namespace App\Domain\Auction\Fee;

use App\Entity\VehicleType;
use App\Domain\Auction\Fee\FeeCode;

final class BuyerBaseFeeCalculator implements FeeCalculatorInterface
{
    
    public function code(): FeeCode { return FeeCode::BUYER_BASE; }

    public function compute(float $basePrice, VehicleType $vehicleType): float
    {
        $fee = $basePrice * ($vehicleType->getBuyerFeePercent() / 100);

        return max(
            (float)$vehicleType->getBuyerFeeMin(),
            min((float)$vehicleType->getBuyerFeeMax(), $fee)
        );
    }
}
