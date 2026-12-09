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
        Schema::create('fee_concessions', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('student_enrollment_id');
            $table->unsignedBigInteger('fee_discount_id');
            
            // ============================================
            // CONCESSION DETAILS
            // ============================================
            $table->string('academic_year', 20);
            
            // ============================================
            // APPLICABILITY
            // ============================================
            // $table->json('applicable_months')->nullable(); // [4,5,6,7] if specific months
            // $table->json('applicable_fee_type_ids')->nullable(); // [1,2,3] if specific fees
            
            // ============================================
            // VALIDITY
            // ============================================
            $table->date('valid_from');
            $table->date('valid_to');
            
            // ============================================
            // APPROVAL
            // ============================================
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->date('approval_date')->nullable();
            $table->text('remarks')->nullable();
            
            // ============================================
            // STATUS
            // ============================================
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'expired',
                'cancelled'
            ])->default('pending');
            
            $table->text('rejection_reason')->nullable();
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->index(['student_enrollment_id', 'academic_year'],'alloc_enroll_ac_year_idx');
            $table->index('fee_discount_id');
            $table->index(['valid_from', 'valid_to']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_concessions');
    }
};

