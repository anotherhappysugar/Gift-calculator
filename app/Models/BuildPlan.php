<?php

namespace App\Models;

use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BuildPlan extends Model
{
    /** @use HasFactory<\Database\Factories\BuildPlanFactory> */
    use HasFactory;

    protected $fillable = ['name', 'difficulty_id', 'room_type', 'player_count', 'gold', 'current_level'];

    protected function casts(): array
    {
        return [
            'room_type' => RoomType::class,
            'gold'      => 'float',
        ];
    }
    public function totalSpent(): float
    {
    return (float) $this->items->sum('price_paid');   // butuh relasi items sudah di-load
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function difficulty(): BelongsTo
    {
        return $this->belongsTo(Difficulty::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PlanItem::class);
    }
}