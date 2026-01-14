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
        Schema::create('pest_attacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planting_area_id')->constrained()->onDelete('cascade');
            $table->foreignId('pest_type_id')->constrained();
            $table->foreignId('observation_period_id')->constrained();
            $table->date('observation_date');
            
            // SISA SERANGAN (dari periode sebelumnya)
            $table->decimal('remaining_light', 10, 2)->default(0)->comment('Sisa serangan ringan (Ha)');
            $table->decimal('remaining_moderate', 10, 2)->default(0)->comment('Sisa serangan sedang (Ha)');
            $table->decimal('remaining_severe', 10, 2)->default(0)->comment('Sisa serangan berat (Ha)');
            $table->decimal('remaining_puso', 10, 2)->default(0)->comment('Sisa PUSO (Ha)');
            
            // TAMBAH SERANGAN (serangan baru periode ini)
            $table->decimal('new_light', 10, 2)->default(0)->comment('Tambah serangan ringan (Ha)');
            $table->decimal('new_moderate', 10, 2)->default(0)->comment('Tambah serangan sedang (Ha)');
            $table->decimal('new_severe', 10, 2)->default(0)->comment('Tambah serangan berat (Ha)');
            $table->decimal('new_puso', 10, 2)->default(0)->comment('Tambah PUSO (Ha)');
            
            // Data Tambahan
            $table->decimal('controlled_area', 10, 2)->default(0)->comment('Luas terkendali (Ha)');
            $table->decimal('harvested_area', 10, 2)->default(0)->comment('Luas panen (Ha)');
            $table->decimal('alert_area', 10, 2)->default(0)->comment('Luas waspada (Ha)');
            
            // Status
            $table->enum('severity_level', ['ringan', 'sedang', 'berat', 'puso', 'waspada'])->nullable()->comment('Tingkat keparahan dominan');
            $table->boolean('is_controlled')->default(false);
            
            // Metadata
            $table->enum('data_source', ['jateng', 'kabupaten', 'manual'])->default('manual');
            $table->string('source_sheet', 50)->nullable();
            $table->integer('source_row_number')->nullable()->comment('Nomor baris di Excel');
            
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
            
            $table->index(['observation_period_id', 'observation_date']);
            $table->index('severity_level');
            $table->index(['planting_area_id', 'pest_type_id']);
            $table->index(['data_source', 'source_sheet']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pest_attacks');
    }
};
