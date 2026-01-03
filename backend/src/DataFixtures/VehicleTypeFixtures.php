<?php

namespace App\DataFixtures;

use App\Entity\VehicleType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class VehicleTypeFixtures extends Fixture
{   
    public const ORDINARY = 'vehicle-ordinary';
    public const LUXURY   = 'vehicle-luxury';
    public function load(ObjectManager $manager): void
    {
        //Véhicule ordinaire
        $ordinary = (new VehicleType())
            ->setCode('ordinary')
            ->setLabel('Ordinaire')
            ->setBuyerFeePercent(10)
            ->setBuyerFeeMin(10)
            ->setBuyerFeeMax(50)
            ->setSellerSpecialPercent(2)
            ->setIsActive(true);

        $manager->persist($ordinary);
        $this->addReference(self::ORDINARY, $ordinary);

        //Véhicule de luxe
        $luxury = (new VehicleType())
            ->setCode('luxury')
            ->setLabel('De luxe')
            ->setBuyerFeePercent(10)
            ->setBuyerFeeMin(25)
            ->setBuyerFeeMax(200)
            ->setSellerSpecialPercent(4)
            ->setIsActive(true);

        $manager->persist($luxury);
        $this->addReference(self::LUXURY, $luxury);

        $manager->flush();
    }
}
