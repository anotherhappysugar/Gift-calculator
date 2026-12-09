<?php

namespace App\Http\Requests;

use App\Enums\RoomType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CalculateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'difficulty'   => ['required', 'exists:difficulties,slug'],
            'room_type'    => ['required', Rule::enum(RoomType::class)],
            'player_count' => ['required', 'integer', 'between:1,20'],
        ];
    }
}