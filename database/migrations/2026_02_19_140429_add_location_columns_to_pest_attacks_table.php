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
            $table->char('regency_id', 4)->nullable()->after('planting_area_id');
            $table->char('district_id', 7)->nullable()->after('regency_id');
            $table->char('village_id', 10)->nullable()->after('district_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pest_attacks', function (Blueprint $table) {
            $table->dropColumn(['regency_id', 'district_id', 'village_id']);
        });
    }
};
