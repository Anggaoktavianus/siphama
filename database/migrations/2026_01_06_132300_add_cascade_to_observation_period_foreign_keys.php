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
        Schema::table('pest_attacks', function (Blueprint $table) {
            $table->dropForeign(['observation_period_id']);
            $table->foreign('observation_period_id')
                  ->references('id')
                  ->on('observation_periods')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pest_attacks', function (Blueprint $table) {
            $table->dropForeign(['observation_period_id']);
            $table->foreign('observation_period_id')
                  ->references('id')
                  ->on('observation_periods');
        });
    }
};
