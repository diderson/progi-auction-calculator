<?php

namespace App\Domain\Auction\Fee;

enum FeeCode: string
{
    case BUYER_BASE = 'buyer_base';
    case SELLER_SPECIAL = 'seller_special';
    case ASSOCIATION = 'association';
    case STORAGE = 'storage';

    public function label(): string
    {
        return match ($this) {
            self::BUYER_BASE => 'Frais de base',
            self::SELLER_SPECIAL => 'Frais spéciaux',
            self::ASSOCIATION => 'Association',
            self::STORAGE => 'Entreposage',
        };
    }
}
