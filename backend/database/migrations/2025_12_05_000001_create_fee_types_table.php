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
        Schema::create('fee_types', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('campus_id');
            
            // ============================================
            // FEE TYPE DETAILS
            // ============================================
            $table->string('name', 100); // e.g., "Tuition Fee", "Lab Fee"
            $table->string('code', 20); // e.g., "TUI", "LAB", "TRN"
            $table->unsignedBigInteger('category_id');
            // $table->unsignedBigInteger('frequency_id');
            // $table->enum('category', [
            //     'academic',
            //     'transport',
            //     'hostel',
            //     'extra_curricular',
            //     'admission',
            //     'examination',
            //     'library',
            //     'laboratory',
            //     'sports',
            //     'other'
            // ])->default('academic');
            
            // $table->enum('frequency', [
            //     'one_time',
            //     'monthly',
            //     'quarterly',
            //     'semi_annually',
            //     'annually'
            // ])->default('monthly');
            
            $table->text('description')->nullable();
            
            // ============================================
            // FEE BEHAVIOR
            // ============================================
            $table->boolean('is_refundable')->default(false);
            $table->boolean('is_optional')->default(false);
            // $table->boolean('is_prorated')->default(false); // Can this fee be prorated?
            
            // ============================================
            // ACCOUNTING
            // ============================================
            $table->string('gl_account_code', 50)->nullable(); // General Ledger code
            
            // ============================================
            // DISPLAY & STATUS
            // ============================================
            $table->integer('display_order')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->unique(['campus_id', 'code']);
            $table->index(['campus_id', 'status']);
            $table->index(['campus_id', 'category_id']);
            $table->index('display_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_types');
    }
};


