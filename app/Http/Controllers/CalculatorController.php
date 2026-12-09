<?php

namespace App\Http\Controllers;

use App\Enums\RoomType;
use App\Http\Requests\CalculateRequest;
use App\Models\Difficulty;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class CalculatorController extends Controller
{
    public function index()
    {
        return view('calculator.index', [
            'difficulties' => Difficulty::all(),
            'roomTypes'    => RoomType::cases(),
            'result'       => null,
        ]);
    }

    public function calculate(CalculateRequest $request)
    {
        try {
            $response = Http::acceptJson()
                ->timeout(10)
                ->post(config('services.internal_api.url') . '/api/calculate', $request->validated());
        } catch (ConnectionException) {
            return back()->withInput()->withErrors([
                'api' => 'Tidak bisa terhubung ke API internal. Pastikan server di port 8001 berjalan.',
            ]);
        }

        if ($response->failed()) {
            return back()->withInput()->withErrors(['api' => 'API internal gagal (HTTP ' . $response->status() . ').']);
        }

        return view('calculator.index', [
            'difficulties' => Difficulty::all(),
            'roomTypes'    => RoomType::cases(),
            'result'       => $response->json('data'),
            'input'        => $request->validated(),
        ]);
    }
}