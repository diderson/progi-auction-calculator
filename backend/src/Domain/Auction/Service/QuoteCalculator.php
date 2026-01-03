<?php

namespace App\Domain\Auction\Service;

use App\Domain\Auction\Fee\FeeCalculatorInterface;
use App\Entity\VehicleType;

final class QuoteCalculator implements QuoteCalculatorInterface
{
    /**
     * @param iterable<FeeCalculatorInterface> $calculators
     */
    public function __construct(private iterable $calculators) {}

    /**
     * @return array{
     *   basePrice: float,
     *   vehicleType: string,
     *   feeLines: array<int,array{code:string,label:string,amount:float}>,
     *   total: float
     * }
     */
    public function calculate(float $basePrice, VehicleType $vehicleType): array
    {
        $basePrice = round($basePrice, 2);

        $lines = [];
        $feesTotal = 0.0;

        foreach ($this->calculators as $calc) {
            $amount = round($calc->compute($basePrice, $vehicleType), 2);
            $lines[] = [
                'code' => $calc->code()->value,
                'label' => $calc->code()->label(),
                'amount' => $amount,
            ];
            $feesTotal += $amount;
        }

        return [
            'basePrice' => $basePrice,
            'vehicleType' => $vehicleType->getCode(),
            'feeLines' => $lines,
            'total' => round($basePrice + $feesTotal, 2),
        ];
    }
}
