<?php

namespace App\Services;

use App\Enums\RoomType;
use App\Models\Difficulty;
use App\Models\Upgrade;
use Illuminate\Support\Collection;

class PriceCalculator
{
    public function table(Difficulty $difficulty, RoomType $room, int $players): Collection
    {
        return Upgrade::with(['prices', 'prerequisite'])
            ->orderByRaw('min_level is null, min_level')
            ->orderBy('name')
            ->get()
            ->map(fn (Upgrade $u) => [
                'upgrade'   => $u->name,
                'min_level' => $u->min_level,
                'requires'  => $u->prerequisite?->name,
                'stacks'    => $u->prices
                    ->where('difficulty_id', $difficulty->id)
                    ->sortBy('stack_level')
                    ->map(fn ($p) => [
                        'stack'      => $p->stack_level,
                        'base_price' => $p->base_price,
                        'price'      => $room->price($p->base_price, $players),
                    ])->values(),
            ]);
    }
}