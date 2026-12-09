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
    Schema::create('upgrades', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique();
        $table->unsignedTinyInteger('min_level')->nullable();
        $table->unsignedTinyInteger('max_stack')->default(1);
        $table->foreignId('prerequisite_id')->nullable()->constrained('upgrades')->nullOnDelete();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('upgrades');
    }
};
