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
        Schema::create('data_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('observation_period_id')->nullable()->constrained();
            
            $table->enum('import_type', ['excel', 'csv', 'api', 'manual']);
            $table->string('source_file', 255)->nullable()->comment('Nama file sumber');
            $table->string('source_sheet', 50)->nullable()->comment('Nama sheet (untuk Excel)');
            $table->string('file_path', 500)->nullable()->comment('Path file yang diimport');
            
            // Statistik Import
            $table->integer('total_rows')->nullable()->comment('Total baris diproses');
            $table->integer('success_rows')->nullable()->comment('Baris berhasil');
            $table->integer('failed_rows')->nullable()->comment('Baris gagal');
            $table->text('error_log')->nullable()->comment('Log error');
            
            // Status
            $table->enum('status', ['processing', 'completed', 'failed', 'partial'])->default('processing');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            $table->foreignId('imported_by')->nullable()->constrained('users');
            $table->timestamps();
            
            $table->index('status');
            $table->index('observation_period_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_imports');
    }
};
