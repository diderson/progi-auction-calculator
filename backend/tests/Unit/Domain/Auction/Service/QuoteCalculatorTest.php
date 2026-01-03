<?php

namespace App\Tests\Unit\Domain\Auction\Service;

use App\Domain\Auction\Fee\AssociationFeeCalculator;
use App\Domain\Auction\Fee\BuyerBaseFeeCalculator;
use App\Domain\Auction\Fee\SellerSpecialFeeCalculator;
use App\Domain\Auction\Fee\StorageFeeCalculator;
use App\Domain\Auction\Service\QuoteCalculator;
use App\Entity\VehicleType;
use PHPUnit\Framework\TestCase;

final class QuoteCalculatorTest extends TestCase
{
    private function tiers(): array
    {
        return [
            ['min' => 1, 'max' => 500, 'fee' => 5],
            ['min' => 501, 'max' => 1000, 'fee' => 10],
            ['min' => 1001, 'max' => 3000, 'fee' => 15],
            ['min' => 3001, 'max' => null, 'fee' => 20],
        ];
    }

    public function test_example_from_spec_1000_ordinary_total_1180(): void
    {
        $type = (new VehicleType())
            ->setCode('ordinary')
            ->setBuyerFeePercent(10)->setBuyerFeeMin(10)->setBuyerFeeMax(50)
            ->setSellerSpecialPercent(2);

        $calculators = [
            new BuyerBaseFeeCalculator(),
            new SellerSpecialFeeCalculator(),
            new AssociationFeeCalculator($this->tiers()),
            new StorageFeeCalculator(100.0),
        ];

        $qc = new QuoteCalculator($calculators);
        $result = $qc->calculate(1000.0, $type);

        self::assertSame(1180.0, $result['total']);
    }

    public function test_case_398_ordinary_matches_table(): void
    {
        $type = (new VehicleType())
            ->setCode('ordinary')
            ->setBuyerFeePercent(10)->setBuyerFeeMin(10)->setBuyerFeeMax(50)
            ->setSellerSpecialPercent(2);

        $qc = new QuoteCalculator([
            new BuyerBaseFeeCalculator(),
            new SellerSpecialFeeCalculator(),
            new AssociationFeeCalculator($this->tiers()),
            new StorageFeeCalculator(100.0),
        ]);

        $r = $qc->calculate(398.0, $type);

        // Total attendu 550.76
        self::assertSame(550.76, $r['total']);
    }
}
