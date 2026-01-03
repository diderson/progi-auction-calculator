<?php

namespace App\Entity;

use App\Repository\VehicleTypeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VehicleTypeRepository::class)]
class VehicleType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40, nullable: true)]
    private ?string $code = null;

    #[ORM\Column(length: 80, nullable: true)]
    private ?string $label = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $buyerFeePercent = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2, nullable: true)]
    private ?string $buyerFeeMin = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2, nullable: true)]
    private ?string $buyerFeeMax = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2, nullable: true)]
    private ?string $sellerSpecialPercent = null;

    #[ORM\Column(nullable: true)]
    private ?bool $isActive = null;

    /**
     * @var Collection<int, Quote>
     */
    #[ORM\OneToMany(targetEntity: Quote::class, mappedBy: 'vehicleType')]
    private Collection $quotes;

    public function __construct()
    {
        $this->quotes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(?string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getBuyerFeePercent(): ?string
    {
        return $this->buyerFeePercent;
    }

    public function setBuyerFeePercent(?string $buyerFeePercent): static
    {
        $this->buyerFeePercent = $buyerFeePercent;

        return $this;
    }

    public function getBuyerFeeMin(): ?string
    {
        return $this->buyerFeeMin;
    }

    public function setBuyerFeeMin(?string $buyerFeeMin): static
    {
        $this->buyerFeeMin = $buyerFeeMin;

        return $this;
    }

    public function getBuyerFeeMax(): ?string
    {
        return $this->buyerFeeMax;
    }

    public function setBuyerFeeMax(?string $buyerFeeMax): static
    {
        $this->buyerFeeMax = $buyerFeeMax;

        return $this;
    }

    public function getSellerSpecialPercent(): ?string
    {
        return $this->sellerSpecialPercent;
    }

    public function setSellerSpecialPercent(?string $sellerSpecialPercent): static
    {
        $this->sellerSpecialPercent = $sellerSpecialPercent;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(?bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    /**
     * @return Collection<int, Quote>
     */
    public function getQuotes(): Collection
    {
        return $this->quotes;
    }

    public function addQuotes(Quote $quotes): static
    {
        if (!$this->quotes->contains($quotes)) {
            $this->quotes->add($quotes);
            $quotes->setVehicleType($this);
        }

        return $this;
    }

    public function removeQuotes(Quote $quotes): static
    {
        if ($this->quotes->removeElement($quotes)) {
            if ($quotes->getVehicleType() === $this) {
                $quotes->setVehicleType(null);
            }
        }

        return $this;
    }
}
