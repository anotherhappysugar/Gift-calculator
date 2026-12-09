<?php

namespace App\Http\Controllers\Api;

use App\Enums\RoomType;
use App\Http\Controllers\Controller;
use App\Http\Requests\CalculateRequest;
use App\Models\Difficulty;
use App\Services\PriceCalculator;

class CalculateController extends Controller
{
    public function __invoke(CalculateRequest $request, PriceCalculator $calculator)
    {
        $difficulty = Difficulty::where('slug', $request->validated('difficulty'))->firstOrFail();
        $room = RoomType::from($request->validated('room_type'));
        $players = (int) $request->validated('player_count');

        return response()->json([
            'meta' => [
                'difficulty'   => $difficulty->slug,
                'room_type'    => $room->value,
                'player_count' => $players,
            ],
            'data' => $calculator->table($difficulty, $room, $players),
        ]);
    }
}