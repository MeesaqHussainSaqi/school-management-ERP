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
        Schema::create('leave_applications', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('campus_id');
            $table->string('academic_year');
            $table->unsignedBigInteger('student_id'); // References student_profiles
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('section_id');
            
            // ============================================
            // LEAVE DETAILS
            // ============================================
            $table->string('application_number')->unique(); // Auto-generated leave number
            
            $table->enum('leave_type', [
                'sick',
                'casual',
                'emergency',
                'medical',
                'family',
                'other'
            ])->default('casual');
            
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedInteger('total_days')->default(1);
            
            $table->text('reason');
            $table->string('attachment')->nullable(); // Medical certificate, etc.
            
            // ============================================
            // APPLICATION INFO
            // ============================================
            $table->enum('applied_by_type', ['parent', 'student', 'guardian'])->default('parent');
            $table->unsignedBigInteger('applied_by'); // User ID
            $table->timestamp('applied_at');
            
            // ============================================
            // APPROVAL WORKFLOW
            // ============================================
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'cancelled'
            ])->default('pending');
            
            $table->unsignedBigInteger('approved_by')->nullable(); // Teacher/Admin ID
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_remarks')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // ============================================
            // CANCELLATION
            // ============================================
            $table->unsignedBigInteger('cancelled_by')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            
            // ============================================
            // ADDITIONAL
            // ============================================
            $table->text('remarks')->nullable();
            $table->boolean('is_half_day')->default(false);
            $table->enum('half_day_session', ['morning', 'afternoon'])->nullable();
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->index('campus_id');
            $table->index('academic_year');
            $table->index('student_id');
            $table->index('class_id');
            $table->index('section_id');
            $table->index('leave_type');
            $table->index('status');
            $table->index('start_date');
            $table->index('end_date');
            $table->index('applied_by');
            $table->index('approved_by');
            $table->index('application_number');
            $table->index(['student_id', 'academic_year']);
            $table->index(['campus_id', 'academic_year', 'status']);
            $table->index(['start_date', 'end_date', 'status']);
            
            // ============================================
            // FOREIGN KEYS (Commented for flexibility)
            // ============================================
            // $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
            // $table->foreign('student_id')->references('id')->on('student_profiles')->onDelete('cascade');
            // $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            // $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
            // $table->foreign('applied_by')->references('id')->on('users')->onDelete('restrict');
            // $table->foreign('approved_by')->references('id')->on('users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_applications');
    }
};

