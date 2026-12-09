<?php

namespace App\Http\Requests;

use App\Enums\RoomType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // kepemilikan plan dicek di controller
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:60'],
            'difficulty_id' => ['required', 'exists:difficulties,id'],
            'room_type'     => ['required', Rule::enum(RoomType::class)],
            'player_count'  => ['required', 'integer', 'between:1,20'],
            'gold'          => ['required', 'numeric', 'min:0', 'max:99999999'],
            'current_level' => ['required', 'integer', 'between:1,50'],
        ];
    }
}