<?php

namespace App\Infrastructure\Http\View;

use App\Entity\Quote;
use App\Entity\QuoteFeeLine;
use App\Domain\Auction\Fee\FeeCode;

final class QuoteViewFactory
{
    /**
     * @return array<string,mixed>
     */
    public function toTableRow(Quote $q): array
    {
        $feesByCode = [];
        foreach ($q->getQuoteFeeLines() as $line) {
            /** @var QuoteFeeLine $line */
            $feesByCode[$line->getFeeCode()->value] = (float) $line->getAmount();
        }

        return [
            'id' => $q->getId(),
            'basePrice' => (float) $q->getBasePrice(),
            'vehicleType' => [
                'code' => $q->getVehicleType()->getCode(),
                'label' => $q->getVehicleType()->getLabel(),
            ],
            'fees' => [
                'base' => $feesByCode[FeeCode::BUYER_BASE->value] ?? 0.0,
                'special' => $feesByCode[FeeCode::SELLER_SPECIAL->value] ?? 0.0,
                'association' => $feesByCode[FeeCode::ASSOCIATION->value] ?? 0.0,
                'storage' => $feesByCode[FeeCode::STORAGE->value] ?? 0.0,
            ],
            'total' => (float) $q->getTotal(),
            'createdAt' => $q->getCreatedAt()?->format(DATE_ATOM),
        ];
    }

    /**
     * @return array<string,mixed>
     */
    public function toDetail(Quote $q): array
    {
        $row = $this->toTableRow($q);

        $row['feeLines'] = array_map(static fn (QuoteFeeLine $l) => [
            'code' => $l->getFeeCode()->value,
            'label' => $l->getLabel(),
            'amount' => (float) $l->getAmount(),
        ], $q->getQuoteFeeLines()->toArray());

        return $row;
    }
}
