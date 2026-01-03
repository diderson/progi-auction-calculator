<?php

namespace App\Domain\Auction\Fee;

use App\Entity\VehicleType;
use App\Domain\Auction\Fee\FeeCode;

interface FeeCalculatorInterface
{
    public function code(): FeeCode;

    /**
     * @return float amount in dollars
     */
    public function compute(float $basePrice, VehicleType $vehicleType): float;
}
