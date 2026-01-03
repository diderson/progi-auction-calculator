<?php

namespace App\Tests\Unit\Application\Auction;

use App\Application\Auction\CreateQuoteHandler;
use App\Domain\Auction\Fee\FeeCode;
use App\Domain\Auction\Service\QuoteCalculatorInterface;
use App\Entity\Quote;
use App\Entity\User;
use App\Entity\VehicleType;
use App\Repository\VehicleTypeRepository;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

final class CreateQuoteHandlerTest extends TestCase
{
    public function test_it_creates_quote_persists_fee_lines_and_flushes(): void
    {
        $user = (new User())->setEmail('demo@example.com');

        $vehicleType = (new VehicleType())
            ->setCode('ordinary')
            ->setLabel('Ordinaire');

        $repo = $this->createMock(VehicleTypeRepository::class);
        $repo->expects(self::once())
            ->method('findOneBy')
            ->with(['code' => 'ordinary', 'isActive' => true])
            ->willReturn($vehicleType);

        $calc = $this->createMock(QuoteCalculatorInterface::class);
        $calc->expects(self::once())
            ->method('calculate')
            ->with(1000.0, $vehicleType)
            ->willReturn([
                'total' => 1180.0,
                'feeLines' => [
                    ['code' => FeeCode::BUYER_BASE->value, 'label' => 'Frais de base', 'amount' => 50.0],
                    ['code' => FeeCode::SELLER_SPECIAL->value, 'label' => 'Frais spéciaux', 'amount' => 20.0],
                    ['code' => FeeCode::ASSOCIATION->value, 'label' => 'Association', 'amount' => 10.0],
                    ['code' => FeeCode::STORAGE->value, 'label' => 'Entreposage', 'amount' => 100.0],
                ],
            ]);

        $em = $this->createMock(EntityManagerInterface::class);

        $em->expects(self::once())
            ->method('getRepository')
            ->with(VehicleType::class)
            ->willReturn($repo);

        $em->expects(self::atLeastOnce())
            ->method('persist')
            ->with(self::callback(static function ($entity): bool {
                return $entity instanceof Quote || $entity instanceof \App\Entity\QuoteFeeLine;
            }));

        $em->expects(self::once())->method('flush');

        $handler = new CreateQuoteHandler($em, $calc);

        $quote = $handler->handle(
            basePrice: 1000.0,
            vehicleTypeCode: 'ordinary',
            user: $user
        );

        self::assertInstanceOf(Quote::class, $quote);
        self::assertSame('1000.00', $quote->getBasePrice());
        self::assertSame('1180.00', $quote->getTotal());
        self::assertSame('ordinary', $quote->getVehicleType()?->getCode());
        self::assertSame($user, $quote->getQuotedBy());
        self::assertCount(4, $quote->getQuoteFeeLines());
    }

    public function test_it_throws_when_vehicle_type_not_found(): void
    {
        $user = (new User())->setEmail('demo@example.com');

        $repo = $this->createMock(VehicleTypeRepository::class);
        $repo->expects(self::once())
            ->method('findOneBy')
            ->with(['code' => 'unknown', 'isActive' => true])
            ->willReturn(null);

        $calc = $this->createMock(QuoteCalculatorInterface::class);
        $calc->expects(self::never())->method('calculate');

        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())
            ->method('getRepository')
            ->with(VehicleType::class)
            ->willReturn($repo);

        $em->expects(self::never())->method('persist');
        $em->expects(self::never())->method('flush');

        $handler = new CreateQuoteHandler($em, $calc);

        $this->expectException(\InvalidArgumentException::class);

        $handler->handle(
            basePrice: 1000.0,
            vehicleTypeCode: 'unknown',
            user: $user
        );
    }
}
