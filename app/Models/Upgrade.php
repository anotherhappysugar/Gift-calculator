<?php

namespace App\Models;

use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Upgrade extends Model
{
    protected $fillable = ['name', 'min_level', 'max_stack', 'prerequisite_id'];

    public function prices(): HasMany { return $this->hasMany(UpgradePrice::class); }
    public function prerequisite(): BelongsTo { return $this->belongsTo(Upgrade::class, 'prerequisite_id'); }
    public function unlocks(): HasMany { return $this->hasMany(Upgrade::class, 'prerequisite_id'); }

    /** @param array{casual:string,standard:string,extreme:string} $prices  contoh: "75,150" */
    public function syncPrices(array $prices): void
    {
        $this->prices()->delete();
        foreach (Difficulty::all() as $difficulty) {
            $list = array_map('intval', explode(',', $prices[$difficulty->slug]));
            for ($stack = 1; $stack <= $this->max_stack; $stack++) {
                // harga kurang dari jumlah stack → pakai harga terakhir (flat)
                $this->prices()->create([
                    'difficulty_id' => $difficulty->id,
                    'stack_level'   => $stack,
                    'base_price'    => $list[min($stack, count($list)) - 1],
                ]);
            }
        }
    }

    public function priceStrings(): array   // untuk form edit, butuh prices.difficulty ter-load
    {
        return $this->prices->groupBy('difficulty.slug')
            ->map(fn ($g) => $g->sortBy('stack_level')->pluck('base_price')->implode(','))
            ->all();
    }

}
