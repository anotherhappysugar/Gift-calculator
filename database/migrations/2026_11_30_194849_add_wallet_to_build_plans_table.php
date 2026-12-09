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
        Schema::table('build_plans', function (Blueprint $table) {
            $table->decimal('gold', 12, 2)->default(0)->after('player_count');
            $table->unsignedTinyInteger('current_level')->default(1)->after('gold');
        });

        Schema::table('plan_items', function (Blueprint $table) {
            $table->decimal('price_paid', 10, 2)->default(0)->after('bought_at_level');
        });
    }

        /**
         * Reverse the migrations.
         */
    public function down(): void
    {
        Schema::table('build_plans', function (Blueprint $table) {
            $table->dropColumn(['gold', 'current_level']);
        });

        Schema::table('plan_items', function (Blueprint $table) {
            $table->dropColumn('price_paid');
        });
    }
};
