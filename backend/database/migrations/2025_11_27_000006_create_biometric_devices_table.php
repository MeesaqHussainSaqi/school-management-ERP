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
        Schema::create('biometric_devices', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('campus_id');
            
            // ============================================
            // DEVICE DETAILS
            // ============================================
            $table->string('device_name');
            $table->string('device_code')->unique(); // Unique identifier
            $table->string('device_model')->nullable();
            $table->string('serial_number')->nullable();
            
            // ============================================
            // LOCATION
            // ============================================
            $table->string('location'); // e.g., "Main Gate", "Building A - Floor 1"
            $table->string('location_code')->nullable();
            
            // ============================================
            // NETWORK SETTINGS
            // ============================================
            $table->string('ip_address')->nullable();
            $table->string('port')->default('4370');
            $table->string('mac_address')->nullable();
            
            // ============================================
            // DEVICE TYPE & PURPOSE
            // ============================================
            $table->enum('device_type', [
                'fingerprint',
                'face_recognition',
                'card_reader',
                'iris',
                'hybrid'
            ])->default('fingerprint');
            
            $table->enum('purpose', [
                'student_attendance',
                'staff_attendance',
                'both'
            ])->default('student_attendance');
            
            // ============================================
            // STATUS & SYNC
            // ============================================
            $table->enum('status', [
                'active',
                'inactive',
                'maintenance',
                'offline'
            ])->default('active');
            
            $table->timestamp('last_sync_at')->nullable();
            $table->boolean('auto_sync_enabled')->default(true);
            $table->unsignedInteger('sync_interval_minutes')->default(15);
            
            // ============================================
            // CONFIGURATION
            // ============================================
            $table->json('configuration')->nullable(); // Device-specific settings
            $table->json('features')->nullable(); // Supported features
            
            // ============================================
            // ADDITIONAL
            // ============================================
            $table->text('remarks')->nullable();
            $table->date('installation_date')->nullable();
            $table->date('warranty_expiry_date')->nullable();
            $table->string('vendor_name')->nullable();
            $table->string('vendor_contact')->nullable();
            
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
            $table->index('device_code');
            $table->index('status');
            $table->index('device_type');
            $table->index('purpose');
            $table->index(['campus_id', 'status']);
            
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
        Schema::dropIfExists('biometric_devices');
    }
};

