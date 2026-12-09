<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpgradeRequest;
use App\Models\Upgrade;
use Illuminate\Support\Facades\DB;

class UpgradeController extends Controller
{
    public function index()
    {
        $upgrades = Upgrade::with(['prerequisite', 'prices.difficulty'])
            ->orderByRaw('min_level is null, min_level')
            ->orderBy('name')
            ->get();

        return view('admin.upgrades.index', compact('upgrades'));
    }

    public function create()
    {
        return view('admin.upgrades.create', [
            'upgrade' => new Upgrade,
            'options' => Upgrade::orderBy('name')->get(),
            'prices'  => [],
        ]);
    }

    public function store(UpgradeRequest $request)
    {
        DB::transaction(function () use ($request) {
            $upgrade = Upgrade::create($request->safe()->only(['name', 'min_level', 'max_stack', 'prerequisite_id']));
            $upgrade->syncPrices($request->validated('prices'));
        });

        return redirect()->route('admin.upgrades.index')->with('status', 'Upgrade ditambahkan.');
    }

    public function edit(Upgrade $upgrade)
    {
        $upgrade->load('prices.difficulty');

        return view('admin.upgrades.edit', [
            'upgrade' => $upgrade,
            'options' => Upgrade::where('id', '!=', $upgrade->id)->orderBy('name')->get(),
            'prices'  => $upgrade->priceStrings(),
        ]);
    }

    public function update(UpgradeRequest $request, Upgrade $upgrade)
    {
        DB::transaction(function () use ($request, $upgrade) {
            $upgrade->update($request->safe()->only(['name', 'min_level', 'max_stack', 'prerequisite_id']));
            $upgrade->syncPrices($request->validated('prices'));
        });

        return redirect()->route('admin.upgrades.index')->with('status', 'Upgrade diperbarui.');
    }

    public function destroy(Upgrade $upgrade)
    {
        $upgrade->delete();

        return redirect()->route('admin.upgrades.index')->with('status', 'Upgrade dihapus.');
    }
}