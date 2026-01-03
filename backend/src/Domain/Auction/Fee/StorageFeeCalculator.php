<?php

namespace App\Domain\Auction\Fee;

use App\Entity\VehicleType;
use App\Domain\Auction\Fee\FeeCode;

final class StorageFeeCalculator implements FeeCalculatorInterface
{
    public function __construct(
        private float $storageFee
    ) {}

    public function code(): FeeCode { return FeeCode::STORAGE; }

    public function compute(float $basePrice, VehicleType $vehicleType): float
    {
        return $this->storageFee;
    }
}
