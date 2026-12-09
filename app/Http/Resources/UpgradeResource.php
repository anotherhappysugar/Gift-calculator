<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UpgradeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'min_level'    => $this->min_level,
            'max_stack'    => $this->max_stack,
            'prerequisite' => $this->whenLoaded('prerequisite', fn () => $this->prerequisite?->name),
            'base_prices'  => $this->whenLoaded('prices', fn () => $this->prices
                ->groupBy('difficulty.slug')
                ->map(fn ($g) => $g->sortBy('stack_level')->pluck('base_price')->values())),
        ];
    }
}