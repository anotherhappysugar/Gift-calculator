<?php

namespace App\Models;

use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UpgradePrice extends Model
{
    public $timestamps = false;
    protected $fillable = ['upgrade_id', 'difficulty_id', 'stack_level', 'base_price'];
    public function upgrade(): BelongsTo { return $this->belongsTo(Upgrade::class); }
    public function difficulty(): BelongsTo { return $this->belongsTo(Difficulty::class); }

}
