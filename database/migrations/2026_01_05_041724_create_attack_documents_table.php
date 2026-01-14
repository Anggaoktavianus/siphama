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
        Schema::create('attack_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pest_attack_id')->constrained()->onDelete('cascade');
            
            $table->enum('document_type', ['foto', 'video', 'pdf', 'excel', 'lainnya']);
            $table->string('file_name', 255);
            $table->string('file_path', 500)->comment('Path file di storage');
            $table->bigInteger('file_size')->nullable()->comment('Ukuran file (bytes)');
            $table->string('mime_type', 100)->nullable();
            
            $table->string('title', 200)->nullable();
            $table->text('description')->nullable();
            
            // Metadata Foto
            $table->timestamp('taken_at')->nullable()->comment('Waktu pengambilan foto');
            $table->decimal('latitude', 10, 8)->nullable()->comment('Koordinat foto');
            $table->decimal('longitude', 11, 8)->nullable();
            
            $table->foreignId('uploaded_by')->nullable()->constrained('users');
            $table->timestamps();
            
            $table->index('document_type');
            $table->index('pest_attack_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attack_documents');
    }
};
