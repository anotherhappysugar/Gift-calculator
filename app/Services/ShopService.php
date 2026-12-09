<?php

namespace App\Services;

use App\Models\BuildPlan;
use App\Models\Upgrade;
use Illuminate\Support\Collection;

class ShopService
{
    /** Upgrade yang tampil di shop pada $shopLevel untuk plan tertentu. */
    public function availableFor(BuildPlan $plan, int $shopLevel): Collection
    {
        $plan->loadMissing('items');
        $owned = $plan->items->groupBy('upgrade_id');

        return Upgrade::with('prices')->get()->map(function (Upgrade $u) use ($plan, $shopLevel, $owned) {
            $bought = $owned->get($u->id, collect());
            $nextStack = $bought->count() + 1;

            if ($nextStack > $u->max_stack) return null;                            // stack habis
            if ($u->min_level !== null && $shopLevel < $u->min_level) return null;  // level belum cukup

            if ($u->prerequisite_id) {
                $pre = $owned->get($u->prerequisite_id);
                // syarat harus dibeli di level SEBELUM shop ini
                if (! $pre || $pre->min('bought_at_level') >= $shopLevel) return null;
            } elseif ($u->min_level === null) {
                return null;
            }

            $base = $u->prices->first(
                fn ($p) => $p->difficulty_id == $plan->difficulty_id && $p->stack_level == $nextStack
            )?->base_price;
            if ($base === null) return null;

            return [
                'upgrade' => $u,
                'stack'   => $nextStack,
                'price'   => $plan->room_type->price($base, $plan->player_count),
            ];
        })->filter()->values();
    }
}