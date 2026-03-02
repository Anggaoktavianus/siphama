<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pest_attacks', function (Blueprint $table) {
            $table->unsignedBigInteger('commodity_id')->nullable()->after('village_id');
            $table->string('variety_text')->nullable()->after('commodity_id');
            $table->decimal('total_area', 10, 2)->nullable()->after('variety_text');

            $table->foreign('commodity_id')->references('id')->on('commodities')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pest_attacks', function (Blueprint $table) {
            $table->dropForeign(['commodity_id']);
            $table->dropColumn(['commodity_id', 'variety_text', 'total_area']);
        });
    }
};
