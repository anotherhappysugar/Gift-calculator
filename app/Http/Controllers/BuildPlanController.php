<?php

namespace App\Http\Controllers;

use App\Enums\RoomType;
use App\Http\Requests\PlanRequest;
use App\Models\BuildPlan;
use App\Models\Difficulty;
use App\Services\ShopService;
use Illuminate\Http\Request;

class BuildPlanController extends Controller
{
    public function index(Request $request)
    {
        $plans = $request->user()->plans()
            ->with(['difficulty', 'items'])   // eager loading, cegah N+1
            ->latest()->get();

        return view('plans.index', compact('plans'));
    }

    public function create()
    {
        return view('plans.create', [
            'plan'         => new BuildPlan,
            'difficulties' => Difficulty::all(),
            'roomTypes'    => RoomType::cases(),
        ]);
    }

    public function store(PlanRequest $request)
    {
        $plan = $request->user()->plans()->create($request->validated());

        return redirect()->route('plans.show', $plan)->with('status', 'Plan dibuat.');
    }

    public function show(BuildPlan $plan, ShopService $shop)
    {
        $this->own($plan);
        $plan->load(['difficulty', 'items.upgrade']);

        return view('plans.show', [
            'plan'      => $plan,
            'available' => $shop->availableFor($plan, $plan->current_level),
        ]);
    }

    public function edit(BuildPlan $plan)
    {
        $this->own($plan);

        return view('plans.edit', [
            'plan'         => $plan,
            'difficulties' => Difficulty::all(),
            'roomTypes'    => RoomType::cases(),
        ]);
    }

    public function update(PlanRequest $request, BuildPlan $plan)
    {
        $this->own($plan);
        $plan->update($request->validated());

        return redirect()->route('plans.show', $plan)->with('status', 'Plan diperbarui.');
    }

    public function updateWallet(Request $request, BuildPlan $plan)
    {
        $this->own($plan);

        $data = $request->validate([
            'gold'          => ['required', 'numeric', 'min:0', 'max:99999999'],
            'current_level' => ['required', 'integer', 'between:1,50'],
        ]);

        $plan->update($data);

        return redirect()->route('plans.show', $plan)->with('status', 'Saldo dan level diperbarui.');
    }

    public function destroy(BuildPlan $plan)
    {
        $this->own($plan);
        $plan->delete();

        return redirect()->route('plans.index')->with('status', 'Plan dihapus.');
    }

    private function own(BuildPlan $plan): void
    {
        abort_if($plan->user_id !== auth()->id(), 403);
    }
}