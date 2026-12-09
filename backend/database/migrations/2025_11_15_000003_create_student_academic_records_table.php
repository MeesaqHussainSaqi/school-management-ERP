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
        Schema::create('student_academic_records', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('student_profile_id');
            $table->unsignedBigInteger('enrollment_id');
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('section_id');
            
            // ============================================
            // ACADEMIC PERIOD
            // ============================================
            $table->string('academic_year'); // e.g., "2024-2025"
            $table->enum('term', ['1st_term', '2nd_term', '3rd_term', 'annual', 'semester_1', 'semester_2'])->nullable();
            $table->string('exam_type')->nullable(); // e.g., "Mid-term", "Final", "Quiz"
            
            // ============================================
            // PERFORMANCE METRICS
            // ============================================
            $table->decimal('total_marks', 8, 2)->nullable();
            $table->decimal('obtained_marks', 8, 2)->nullable();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->string('grade')->nullable(); // A+, A, B+, etc.
            $table->integer('class_rank')->nullable();
            $table->integer('section_rank')->nullable();
            
            // ============================================
            // ATTENDANCE
            // ============================================
            $table->integer('total_working_days')->nullable();
            $table->integer('days_present')->nullable();
            $table->integer('days_absent')->nullable();
            $table->decimal('attendance_percentage', 5, 2)->nullable();
            
            // ============================================
            // CONDUCT & BEHAVIOR
            // ============================================
            $table->enum('conduct', ['excellent', 'very_good', 'good', 'satisfactory', 'needs_improvement'])->nullable();
            $table->text('teacher_remarks')->nullable();
            $table->text('principal_remarks')->nullable();
            
            // ============================================
            // PROMOTION DECISION
            // ============================================
            $table->enum('result_status', ['promoted', 'detained', 'conditionally_promoted', 'under_review'])->nullable();
            $table->boolean('is_promoted')->default(false);
            $table->date('result_date')->nullable();
            
            // ============================================
            // ACHIEVEMENTS
            // ============================================
            $table->json('achievements')->nullable(); // Awards, certificates, etc.
            $table->json('extra_curricular_performance')->nullable();
            
            // ============================================
            // ADDITIONAL
            // ============================================
            $table->json('subject_wise_marks')->nullable(); // Detailed subject marks
            $table->text('remarks')->nullable();
            $table->json('settings')->nullable();
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->index('student_profile_id');
            $table->index('enrollment_id');
            $table->index('school_id');
            $table->index('campus_id');
            $table->index('class_id');
            $table->index('academic_year');
            $table->index(['student_profile_id', 'academic_year']);
            $table->index(['enrollment_id', 'term']);
            
            // Foreign keys
            // $table->foreign('student_profile_id')->references('id')->on('student_profiles')->onDelete('cascade');
            // $table->foreign('enrollment_id')->references('id')->on('student_enrollments')->onDelete('cascade');
            // $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            // $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
            // $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            // $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_academic_records');
    }
};






