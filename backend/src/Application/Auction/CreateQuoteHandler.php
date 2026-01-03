<?php

namespace App\Application\Auction;

use App\Domain\Auction\Fee\FeeCode;
use App\Domain\Auction\Service\QuoteCalculatorInterface;
use App\Entity\Quote;
use App\Entity\QuoteFeeLine;
use App\Entity\User;
use App\Entity\VehicleType;
use Doctrine\ORM\EntityManagerInterface;

final class CreateQuoteHandler
{
    public function __construct(
        private EntityManagerInterface $em,
        private QuoteCalculatorInterface $calculator,
    ) {}

    public function handle( User $user, float $basePrice, string $vehicleTypeCode): Quote
    {
        /** @var \App\Repository\VehicleTypeRepository $repo */
        $repo = $this->em->getRepository(VehicleType::class);

        $vehicleType = $repo->findOneBy(['code' => $vehicleTypeCode, 'isActive' => true]);

        
        if (!$vehicleType) {
            throw new \InvalidArgumentException('Vehicle type not found.');
        }

        $result = $this->calculator->calculate($basePrice, $vehicleType);

        $quote = (new Quote())
            ->setQuotedBy($user)
            ->setVehicleType($vehicleType)
            ->setBasePrice(number_format($basePrice, 2, '.', ''))
            ->setTotal(number_format((float) $result['total'], 2, '.', ''))
            ->setCreatedAt(new \DateTimeImmutable());

        foreach (($result['feeLines'] ?? []) as $line) {
            $feeLine = (new QuoteFeeLine())
                ->setFeeCode(FeeCode::from($line['code']))
                ->setLabel((string) ($line['label'] ?? FeeCode::from($line['code'])->label()))
                ->setAmount(number_format((float) $line['amount'], 2, '.', ''));

            $quote->addQuoteFeeLine($feeLine);
        }

        $this->em->persist($quote);
        $this->em->flush();

        return $quote;
    }
}
