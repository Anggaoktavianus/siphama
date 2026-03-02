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
        Schema::create('pest_attack_variety', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pest_attack_id');
            $table->unsignedBigInteger('variety_id');
            // $table->timestamps(); // Pivot tables usually don't need timestamps unless tracked, but can be added if needed. Let's keep it simple.

            $table->foreign('pest_attack_id')->references('id')->on('pest_attacks')->cascadeOnDelete();
            $table->foreign('variety_id')->references('id')->on('varieties')->cascadeOnDelete();

            $table->unique(['pest_attack_id', 'variety_id']); // Prevent duplicates
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pest_attack_variety');
    }
};
