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
        // For Pest Attacks
        Schema::table('pest_attacks', function (Blueprint $table) {
            $table->string('status')->default('submitted')->after('notes'); // submitted, approved_district, approved_regency, approved_lab, approved, revision, rejected
            $table->string('rejection_note')->nullable()->after('status');
            
            $table->foreignId('approved_by_district')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_regency')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_lab')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_province')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
        });

        // For Pest Controls
        Schema::table('pest_controls', function (Blueprint $table) {
            $table->string('status')->default('submitted')->after('notes');
            $table->string('rejection_note')->nullable()->after('status');
            
            $table->foreignId('approved_by_district')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_regency')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_lab')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_province')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pest_attacks', function (Blueprint $table) {
            $table->dropForeign(['approved_by_district']);
            $table->dropForeign(['approved_by_regency']);
            $table->dropForeign(['approved_by_lab']);
            $table->dropForeign(['approved_by_province']);
            $table->dropColumn([
                'status', 
                'rejection_note', 
                'approved_by_district', 
                'approved_by_regency', 
                'approved_by_lab', 
                'approved_by_province', 
                'approved_at'
            ]);
        });
        
        Schema::table('pest_controls', function (Blueprint $table) {
            $table->dropForeign(['approved_by_district']);
            $table->dropForeign(['approved_by_regency']);
            $table->dropForeign(['approved_by_lab']);
            $table->dropForeign(['approved_by_province']);
            $table->dropColumn([
                'status', 
                'rejection_note', 
                'approved_by_district', 
                'approved_by_regency', 
                'approved_by_lab', 
                'approved_by_province', 
                'approved_at'
            ]);
        });
    }
};
