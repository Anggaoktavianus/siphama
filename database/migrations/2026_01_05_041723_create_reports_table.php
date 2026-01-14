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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('observation_period_id')->constrained();
            $table->char('regency_id', 4)->nullable();
            
            $table->enum('report_type', ['harian', 'mingguan', 'bulanan', 'musiman', 'tahunan', 'khusus']);
            $table->string('report_code', 50)->unique()->nullable()->comment('Kode laporan');
            $table->date('report_date');
            $table->string('title', 200);
            
            // File Laporan
            $table->string('file_path', 255)->nullable()->comment('Path file laporan');
            $table->string('file_type', 20)->nullable()->comment('pdf, xlsx, docx');
            $table->bigInteger('file_size')->nullable();
            
            // Ringkasan
            $table->text('summary')->nullable()->comment('Ringkasan laporan');
            $table->decimal('total_attack_area', 10, 2)->nullable()->comment('Total luas serangan (Ha)');
            $table->decimal('total_control_area', 10, 2)->nullable()->comment('Total luas pengendalian (Ha)');
            
            // Status
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected', 'published'])->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->text('rejection_reason')->nullable();
            
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
            
            $table->index(['observation_period_id', 'regency_id']);
            $table->index('status');
            $table->index('report_date');
            $table->index('report_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
