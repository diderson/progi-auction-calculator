<?php

namespace App\Entity;

use App\Repository\QuoteFeeLineRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Domain\Auction\Fee\FeeCode;

#[ORM\Entity(repositoryClass: QuoteFeeLineRepository::class)]
class QuoteFeeLine
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'quoteFeeLines')]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?Quote $quote = null;

    #[ORM\Column(length: 40, nullable: true)]
    private ?string $feeCode = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $label = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2, nullable: true)]
    private ?string $amount = null;
    

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getQuote(): ?Quote
    {
        return $this->quote;
    }

    public function setQuote(?Quote $quote): static
    {
        $this->quote = $quote;

        return $this;
    }

    public function getFeeCode(): ?FeeCode
    {
        return $this->feeCode ? FeeCode::from($this->feeCode) : null;
    }

    public function setFeeCode(FeeCode $code): self
    {
        $this->feeCode = $code->value;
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

    public function getAmount(): ?string
    {
        return $this->amount;
    }

    public function setAmount(?string $amount): static
    {
        $this->amount = $amount;

        return $this;
    }
}
