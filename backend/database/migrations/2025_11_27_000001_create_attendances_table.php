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
        Schema::create('attendances', function (Blueprint $table) {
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
            // ATTENDANCE DETAILS
            // ============================================
            $table->date('date');
            $table->enum('attendance_status', [
                'present',
                'absent',
                'late',
                'half_day',
                'leave'
            ])->default('present');
            
            $table->enum('attendance_type', ['daily', 'class_wise'])->default('daily');
            $table->unsignedInteger('period_number')->nullable(); // For class-wise attendance
            
            // ============================================
            // MARKING INFO
            // ============================================
            $table->unsignedBigInteger('marked_by'); // Teacher/Staff ID
            $table->timestamp('marked_at');
            $table->text('remarks')->nullable();
            
            // ============================================
            // BIOMETRIC INTEGRATION (Future)
            // ============================================
            $table->unsignedBigInteger('biometric_log_id')->nullable();
            
            // ============================================
            // NOTIFICATIONS
            // ============================================
            $table->timestamp('parent_notified_at')->nullable();
            $table->boolean('parent_notification_sent')->default(false);
            
            $table->enum('status', [
                'active',
                'inactive'
            ])->default('active');
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->index('student_id');
            $table->index('date');
            $table->index('class_id');
            $table->index('section_id');
            $table->index('campus_id');
            $table->index('academic_year');
            $table->index('attendance_status');
            $table->index('attendance_type');
            $table->index(['student_id', 'date']);
            $table->index(['class_id', 'date']);
            $table->index(['campus_id', 'date']);
            $table->index(['campus_id', 'academic_year', 'date']);
            $table->index(['student_id', 'academic_year']);
            
            // Unique constraint - prevent duplicate attendance
            $table->unique(['student_id', 'date', 'attendance_type', 'period_number'], 'unique_attendance');
            
            // ============================================
            // FOREIGN KEYS (Commented for flexibility)
            // ============================================
            // $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
            // $table->foreign('student_id')->references('id')->on('student_profiles')->onDelete('cascade');
            // $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            // $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
            // $table->foreign('marked_by')->references('id')->on('users')->onDelete('restrict');
            // $table->foreign('biometric_log_id')->references('id')->on('biometric_logs')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};

