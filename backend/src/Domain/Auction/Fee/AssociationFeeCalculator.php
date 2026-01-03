<?php

namespace App\Domain\Auction\Fee;

use App\Entity\VehicleType;
use App\Domain\Auction\Fee\FeeCode;

final class AssociationFeeCalculator implements FeeCalculatorInterface
{
    /**
     * @param array<int,array{min:int,max:?int,fee:float|int}> $tiers
     */
    public function __construct(
        private array $tiers
    ) {}

    public function code(): FeeCode
    {
        return FeeCode::ASSOCIATION;
    }

    public function compute(float $basePrice, VehicleType $vehicleType): float
    {
        $price = (int) round($basePrice);

        foreach ($this->tiers as $tier) {
            $min = (int) $tier['min'];
            $max = $tier['max'] !== null ? (int) $tier['max'] : null;

            if ($price >= $min && ($max === null || $price <= $max)) {
                return (float) $tier['fee'];
            }
        }

        return 0.0;
    }
}
