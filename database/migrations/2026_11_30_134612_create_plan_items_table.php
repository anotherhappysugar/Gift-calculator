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
    Schema::create('plan_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('build_plan_id')->constrained()->cascadeOnDelete();
        $table->foreignId('upgrade_id')->constrained()->cascadeOnDelete();
        $table->unsignedTinyInteger('stack_level')->default(1);
        $table->unsignedTinyInteger('bought_at_level');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_items');
    }
};
