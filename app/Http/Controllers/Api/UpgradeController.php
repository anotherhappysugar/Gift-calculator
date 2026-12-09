<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpgradeRequest;
use App\Http\Resources\UpgradeResource;
use App\Models\Upgrade;
use Illuminate\Support\Facades\DB;

class UpgradeController extends Controller
{
    public function index()
    {
        return UpgradeResource::collection(
            Upgrade::with(['prerequisite', 'prices.difficulty'])->orderBy('name')->paginate(15)
        );   // 200
    }

    public function show(Upgrade $upgrade)
    {
        return new UpgradeResource($upgrade->load(['prerequisite', 'prices.difficulty']));   // 200, 404 kalau id tidak ada
    }

    public function store(UpgradeRequest $request)
    {
        $upgrade = DB::transaction(function () use ($request) {
            $u = Upgrade::create($request->safe()->only(['name', 'min_level', 'max_stack', 'prerequisite_id']));
            $u->syncPrices($request->validated('prices'));
            return $u;
        });

        return (new UpgradeResource($upgrade->load(['prerequisite', 'prices.difficulty'])))
            ->response()->setStatusCode(201);   // 201 Created
    }

    public function update(UpgradeRequest $request, Upgrade $upgrade)
    {
        DB::transaction(function () use ($request, $upgrade) {
            $upgrade->update($request->safe()->only(['name', 'min_level', 'max_stack', 'prerequisite_id']));
            $upgrade->syncPrices($request->validated('prices'));
        });

        return new UpgradeResource($upgrade->load(['prerequisite', 'prices.difficulty']));   // 200
    }

    public function destroy(Upgrade $upgrade)
    {
        $upgrade->delete();

        return response()->noContent();   // 204
    }
}