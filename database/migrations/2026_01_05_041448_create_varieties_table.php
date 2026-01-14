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
        Schema::create('varieties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commodity_id')->constrained()->onDelete('cascade');
            $table->string('code', 20)->unique()->nullable();
            $table->string('name', 100)->comment('Cakrabuana, IR64, Ciherang, dll');
            $table->text('description')->nullable();
            $table->integer('planting_age_min')->nullable()->comment('Umur tanam minimal (hari)');
            $table->integer('planting_age_max')->nullable()->comment('Umur tanam maksimal (hari)');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('commodity_id');
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('varieties');
    }
};
