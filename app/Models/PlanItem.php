<?php

namespace App\Models;

use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanItem extends Model
{
    protected $fillable = ['upgrade_id', 'stack_level', 'bought_at_level', 'price_paid'];

    protected function casts(): array
    {
        return ['price_paid' => 'float'];
    }
    public function plan(): BelongsTo { return $this->belongsTo(BuildPlan::class, 'build_plan_id'); }
    public function upgrade(): BelongsTo { return $this->belongsTo(Upgrade::class); }
}
