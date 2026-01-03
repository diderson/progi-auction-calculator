<?php

namespace App\Entity;

use App\Repository\QuoteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: QuoteRepository::class)]
class Quote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'quotes')]
    private ?User $quotedBy = null;

    #[ORM\ManyToOne(inversedBy: 'quotes')]
    private ?VehicleType $vehicleType = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2, nullable: true)]
    private ?string $total = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2, nullable: true)]
    private ?string $basePrice = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, QuoteFeeLine>
     */
    #[ORM\OneToMany(targetEntity: QuoteFeeLine::class, mappedBy: 'quote', cascade: ['persist'], orphanRemoval: true)]
    private Collection $quoteFeeLines;

    public function __construct()
    {
        $this->quoteFeeLines = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getQuotedBy(): ?User
    {
        return $this->quotedBy;
    }

    public function setQuotedBy(?User $quotedBy): static
    {
        $this->quotedBy = $quotedBy;

        return $this;
    }

    public function getVehicleType(): ?VehicleType
    {
        return $this->vehicleType;
    }

    public function setVehicleType(?VehicleType $vehicleType): static
    {
        $this->vehicleType = $vehicleType;

        return $this;
    }

    public function getTotal(): ?string
    {
        return $this->total;
    }

    public function setTotal(?string $total): static
    {
        $this->total = $total;

        return $this;
    }

    public function getBasePrice(): ?string
    {
        return $this->basePrice;
    }

    public function setBasePrice(?string $basePrice): static
    {
        $this->basePrice = $basePrice;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * @return Collection<int, QuoteFeeLine>
     */
    public function getQuoteFeeLines(): Collection
    {
        return $this->quoteFeeLines;
    }

    public function addQuoteFeeLine(QuoteFeeLine $quoteFeeLine): static
    {
        if (!$this->quoteFeeLines->contains($quoteFeeLine)) {
            $this->quoteFeeLines->add($quoteFeeLine);
            $quoteFeeLine->setQuote($this);
        }

        return $this;
    }

    public function removeQuoteFeeLine(QuoteFeeLine $quoteFeeLine): static
    {
        if ($this->quoteFeeLines->removeElement($quoteFeeLine)) {
            if ($quoteFeeLine->getQuote() === $this) {
                $quoteFeeLine->setQuote(null);
            }
        }

        return $this;
    }
}
