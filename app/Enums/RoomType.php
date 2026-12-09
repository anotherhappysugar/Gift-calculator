<?php

namespace App\Enums;

enum RoomType: string
{
    case Party = 'party';
    case PartyPlus = 'party_plus';

    public function label(): string
    {
        return match ($this) {
            self::Party => 'Party',
            self::PartyPlus => 'Party+',
        };
    }

    public function price(int $basePrice, int $players): int|float
    {
        $base = (int) ceil($basePrice * sqrt($players));      // ⌈Base × √N⌉

        return match ($this) {
            self::Party => $base,
            self::PartyPlus => round($base / 1.125, 2),       // ⌈…⌉ / 1.125
        };
    }
}