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
        Schema::create('class_attendances', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('campus_id');
            $table->string('academic_year');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('section_id');
            $table->unsignedBigInteger('subject_id')->nullable(); // Nullable for general attendance
            $table->unsignedBigInteger('teacher_id');
            
            // ============================================
            // CLASS ATTENDANCE DETAILS
            // ============================================
            $table->date('date');
            $table->unsignedInteger('period_number')->nullable();
            $table->string('session_name')->nullable(); // e.g., "Morning Session", "Afternoon Session"
            
            // ============================================
            // SUMMARY COUNTS
            // ============================================
            $table->unsignedInteger('total_students')->default(0);
            $table->unsignedInteger('present_count')->default(0);
            $table->unsignedInteger('absent_count')->default(0);
            $table->unsignedInteger('late_count')->default(0);
            $table->unsignedInteger('leave_count')->default(0);
            
            // ============================================
            // ADDITIONAL INFO
            // ============================================
            $table->text('remarks')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->boolean('is_completed')->default(false);
            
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
            $table->index('class_id');
            $table->index('section_id');
            $table->index('subject_id');
            $table->index('teacher_id');
            $table->index('date');
            $table->index(['class_id', 'section_id', 'date']);
            $table->index(['campus_id', 'date']);
            $table->index(['teacher_id', 'date']);
            $table->index(['campus_id', 'academic_year']);
            
            // Unique constraint - prevent duplicate class attendance records
            $table->unique(['class_id', 'section_id', 'date', 'period_number', 'subject_id'], 'unique_class_attendance');
            
            // ============================================
            // FOREIGN KEYS (Commented for flexibility)
            // ============================================
            // $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
            // $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            // $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
            // $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            // $table->foreign('teacher_id')->references('id')->on('users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_attendances');
    }
};

