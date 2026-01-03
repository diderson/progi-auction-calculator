<?php

namespace App\Domain\Auction\Service;

use App\Entity\VehicleType;

interface QuoteCalculatorInterface
{
    /**
     * @return array{total: float, lines: array<int,array{code:string,label:string,amount:float}>}
     */
    public function calculate(float $basePrice, VehicleType $vehicleType): array;
}
