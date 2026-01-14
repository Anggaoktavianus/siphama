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
        Schema::create('observation_periods', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()->comment('TB2-2025-SEP');
            $table->string('name', 100)->comment('TB 2 (16-30 September 2025)');
            $table->enum('season', ['MT1', 'MT2', 'MT3', 'TB1', 'TB2', 'TB3'])->comment('Musim tanam');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('year');
            $table->integer('period_number')->nullable()->comment('Nomor periode dalam tahun (1-24 untuk TB)');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['season', 'year']);
            $table->index(['start_date', 'end_date']);
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observation_periods');
    }
};
