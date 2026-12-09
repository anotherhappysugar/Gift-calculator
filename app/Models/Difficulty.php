<?php

namespace App\Models;

use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Difficulty extends Model
{
    protected $fillable = ['name', 'slug'];
    public function prices(): HasMany { return $this->hasMany(UpgradePrice::class); }
}
