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
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('campus_id');
            $table->string('academic_year');
            
            // ============================================
            // ATTENDANCE TYPE
            // ============================================
            $table->enum('default_type', ['daily', 'class_wise'])->default('daily');
            $table->boolean('enable_daily_attendance')->default(true);
            $table->boolean('enable_class_wise_attendance')->default(false);
            
            // ============================================
            // TIMING SETTINGS
            // ============================================
            $table->time('attendance_start_time')->nullable(); // When teachers can start marking
            $table->time('attendance_end_time')->nullable(); // Last time to mark
            $table->unsignedInteger('grace_period_minutes')->default(15); // Late threshold
            $table->unsignedInteger('half_day_threshold')->default(4); // Hours for half day
            
            // ============================================
            // BACKDATING
            // ============================================
            $table->boolean('allow_backdated_marking')->default(false);
            $table->unsignedInteger('max_backdate_days')->default(0);
            
            // ============================================
            // VALIDATION RULES
            // ============================================
            $table->boolean('require_remarks_for_absent')->default(true);
            $table->boolean('require_remarks_for_late')->default(false);
            $table->boolean('auto_mark_absent_after_cutoff')->default(false);
            $table->time('auto_absent_cutoff_time')->nullable();
            
            // ============================================
            // NOTIFICATIONS
            // ============================================
            $table->boolean('send_parent_notification')->default(true);
            $table->boolean('notify_on_absent')->default(true);
            $table->boolean('notify_on_late')->default(false);
            $table->json('notification_channels')->nullable(); // ['sms', 'email', 'app']
            
            // ============================================
            // ATTENDANCE THRESHOLDS
            // ============================================
            $table->decimal('minimum_attendance_percentage', 5, 2)->default(75.00);
            $table->boolean('enforce_minimum_attendance')->default(false);
            $table->string('low_attendance_action')->nullable(); // 'warning', 'parent_meeting', etc.
            
            // ============================================
            // LEAVE SETTINGS
            // ============================================
            $table->boolean('require_leave_approval')->default(true);
            $table->unsignedInteger('max_casual_leaves')->default(10);
            $table->unsignedInteger('max_sick_leaves')->default(15);
            
            // ============================================
            // BIOMETRIC SETTINGS (Future)
            // ============================================
            $table->boolean('enable_biometric_attendance')->default(false);
            $table->boolean('biometric_auto_mark')->default(false);
            $table->json('biometric_settings')->nullable();
            
            // ============================================
            // ADDITIONAL
            // ============================================
            $table->json('custom_settings')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('remarks')->nullable();
            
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
            $table->index('is_active');
            $table->unique(['campus_id', 'academic_year'], 'unique_campus_year_settings');
            
            // ============================================
            // FOREIGN KEYS (Commented for flexibility)
            // ============================================
            // $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_settings');
    }
};

