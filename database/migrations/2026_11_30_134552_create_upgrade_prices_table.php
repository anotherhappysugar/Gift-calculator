<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('upgrade_prices', function (Blueprint $table) {
        $table->id();
        $table->foreignId('upgrade_id')->constrained()->cascadeOnDelete();
        $table->foreignId('difficulty_id')->constrained()->cascadeOnDelete();
        $table->unsignedTinyInteger('stack_level');
        $table->unsignedInteger('base_price');
        $table->unique(['upgrade_id', 'difficulty_id', 'stack_level']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('upgrade_prices');
    }
};
