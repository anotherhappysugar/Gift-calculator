<?php

namespace App\Http\Controllers;

use App\Models\BuildPlan;
use App\Models\PlanItem;
use App\Services\ShopService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanItemController extends Controller
{
    public function store(Request $request, BuildPlan $plan, ShopService $shop)
    {
        abort_if($plan->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'upgrade_id' => ['required', 'exists:upgrades,id'],
        ]);

        $level = $plan->current_level;

        $offer = $shop->availableFor($plan, $level)
            ->first(fn ($o) => $o['upgrade']->id === (int) $data['upgrade_id']);

        if (! $offer) {
            return back()->withErrors(['upgrade_id' => 'Upgrade ini belum tersedia di level ' . $level . '.']);
        }

        $price = (float) $offer['price'];

        if ($price > $plan->gold) {
            return back()->withErrors([
                'upgrade_id' => 'Gold gift tidak cukup. Butuh ' . number_format($price, 2)
                    . ', saldo ' . number_format($plan->gold, 2) . '.',
            ]);
        }

        DB::transaction(function () use ($plan, $data, $offer, $level, $price) {
            $plan->items()->create([
                'upgrade_id'      => $data['upgrade_id'],
                'stack_level'     => $offer['stack'],
                'bought_at_level' => $level,
                'price_paid'      => $price,
            ]);
            $plan->decrement('gold', $price);
        });

        return redirect()->route('plans.show', $plan)->with('status', $offer['upgrade']->name . ' dibeli.');
    }

    public function destroy(Request $request, BuildPlan $plan, PlanItem $item)
    {
        abort_if($plan->user_id !== $request->user()->id || $item->build_plan_id !== $plan->id, 403);

        DB::transaction(function () use ($plan, $item) {
            $item->loadMissing('upgrade');

            // upgrade turunan yang bergantung pada item ini ikut dibatalkan
            $dependents = $plan->items()
                ->whereIn('upgrade_id', $item->upgrade->unlocks()->pluck('id'))
                ->get();

            $refund = $dependents->sum('price_paid') + $item->price_paid;

            $plan->items()->whereIn('id', $dependents->pluck('id'))->delete();
            $item->delete();
            $plan->increment('gold', $refund);
        });

        return back()->with('status', 'Item dibatalkan, gold gift dikembalikan.');
    }
}