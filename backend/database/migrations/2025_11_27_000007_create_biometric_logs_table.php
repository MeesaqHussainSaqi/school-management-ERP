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
        Schema::create('biometric_logs', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('device_id');
            $table->unsignedBigInteger('campus_id');
            
            // ============================================
            // USER IDENTIFICATION
            // ============================================
            $table->unsignedBigInteger('user_id'); // Can be student_id or staff_id
            $table->enum('user_type', ['student', 'teacher', 'staff'])->default('student');
            $table->string('biometric_id')->nullable(); // ID stored in device
            
            // ============================================
            // LOG DETAILS
            // ============================================
            $table->timestamp('punch_time'); // When the biometric scan happened
            $table->date('punch_date'); // Extracted date for querying
            
            $table->enum('log_type', [
                'in',
                'out',
                'break_out',
                'break_in',
                'unknown'
            ])->default('in');
            
            // ============================================
            // VERIFICATION
            // ============================================
            $table->string('verification_type')->nullable(); // fingerprint, face, card
            $table->unsignedInteger('verification_score')->nullable(); // Match percentage
            $table->boolean('is_verified')->default(true);
            
            // ============================================
            // PROCESSING STATUS
            // ============================================
            $table->boolean('is_processed')->default(false);
            $table->timestamp('processed_at')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable();
            
            $table->unsignedBigInteger('attendance_id')->nullable(); // Link to created attendance record
            
            // ============================================
            // ERROR HANDLING
            // ============================================
            $table->boolean('has_error')->default(false);
            $table->string('error_type')->nullable(); // duplicate, invalid_user, etc.
            $table->text('error_message')->nullable();
            
            // ============================================
            // RAW DATA
            // ============================================
            $table->json('raw_data')->nullable(); // Original data from device
            $table->text('remarks')->nullable();
            
            // ============================================
            // SYNC INFO
            // ============================================
            $table->timestamp('synced_at')->nullable();
            $table->string('sync_batch_id')->nullable(); // Group logs by sync batch
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->index('device_id');
            $table->index('campus_id');
            $table->index('user_id');
            $table->index('user_type');
            $table->index('punch_time');
            $table->index('punch_date');
            $table->index('log_type');
            $table->index('is_processed');
            $table->index('has_error');
            $table->index('attendance_id');
            $table->index(['user_id', 'user_type', 'punch_date']);
            $table->index(['campus_id', 'punch_date', 'is_processed']);
            $table->index(['device_id', 'punch_time']);
            $table->index(['is_processed', 'has_error']);
            
            // ============================================
            // FOREIGN KEYS (Commented for flexibility)
            // ============================================
            // $table->foreign('device_id')->references('id')->on('biometric_devices')->onDelete('cascade');
            // $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
            // $table->foreign('attendance_id')->references('id')->on('attendances')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biometric_logs');
    }
};

