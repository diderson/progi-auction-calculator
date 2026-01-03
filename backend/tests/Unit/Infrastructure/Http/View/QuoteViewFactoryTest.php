<?php

namespace App\Tests\Unit\Infrastructure\Http\View;

use App\Domain\Auction\Fee\FeeCode;
use App\Entity\Quote;
use App\Entity\QuoteFeeLine;
use App\Entity\VehicleType;
use App\Infrastructure\Http\View\QuoteViewFactory;
use PHPUnit\Framework\TestCase;

final class QuoteViewFactoryTest extends TestCase
{
    public function test_toTableRow_contains_expected_fee_columns(): void
    {
        $type = (new VehicleType())
            ->setCode('ordinary')
            ->setLabel('Ordinaire');

        $q = (new Quote())
            ->setVehicleType($type)
            ->setBasePrice('398.00')
            ->setTotal('550.76')
            ->setCreatedAt(new \DateTimeImmutable('2025-01-01T10:00:00+00:00'));

        $lineBase = (new QuoteFeeLine())
            ->setFeeCode(FeeCode::BUYER_BASE)
            ->setLabel('Frais de base')
            ->setAmount('39.80');

        $lineSpecial = (new QuoteFeeLine())
            ->setFeeCode(FeeCode::SELLER_SPECIAL)
            ->setLabel('Frais spéciaux')
            ->setAmount('7.96');

        $lineAssoc = (new QuoteFeeLine())
            ->setFeeCode(FeeCode::ASSOCIATION)
            ->setLabel('Association')
            ->setAmount('5.00');

        $lineStorage = (new QuoteFeeLine())
            ->setFeeCode(FeeCode::STORAGE)
            ->setLabel('Entreposage')
            ->setAmount('100.00');

        $q->addQuoteFeeLine($lineBase);
        $q->addQuoteFeeLine($lineSpecial);
        $q->addQuoteFeeLine($lineAssoc);
        $q->addQuoteFeeLine($lineStorage);

        // Vérifie que l'association bidirectionnelle est correcte
        self::assertSame($q, $lineBase->getQuote());
        self::assertSame($q, $lineSpecial->getQuote());
        self::assertSame($q, $lineAssoc->getQuote());
        self::assertSame($q, $lineStorage->getQuote());

        self::assertCount(4, $q->getQuoteFeeLines());

        $view = new QuoteViewFactory();
        $row = $view->toTableRow($q);

        self::assertSame(398.0, $row['basePrice']);
        self::assertSame('Ordinaire', $row['vehicleType']['label']);

        self::assertEqualsWithDelta(39.8, $row['fees']['base'], 0.00001);
        self::assertEqualsWithDelta(7.96, $row['fees']['special'], 0.00001);
        self::assertEqualsWithDelta(5.0, $row['fees']['association'], 0.00001);
        self::assertEqualsWithDelta(100.0, $row['fees']['storage'], 0.00001);
        self::assertEqualsWithDelta(550.76, $row['total'], 0.00001);
    }
}
