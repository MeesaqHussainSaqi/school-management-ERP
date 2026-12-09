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
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // UNIQUE IDENTIFIER (Global across all schools in your system)
            // ============================================
            $table->string('student_unique_id')->unique(); // e.g., "STU-2024-000001"
            
            // ============================================
            // PERSONAL INFORMATION (Never changes)
            // ============================================
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('father_name');
            $table->string('mother_name');
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female', 'other'])->default('male');
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->nullable();
            $table->string('birth_place')->nullable();
            
            // ============================================
            // IDENTIFICATION
            // ============================================
            $table->string('cnic_b_form')->nullable(); // CNIC or B-Form number
            $table->string('passport_number')->nullable();
            $table->string('nationality')->default('Pakistani');
            $table->string('religion')->nullable();
            $table->string('mother_tongue')->nullable();
            
            // ============================================
            // CONTACT INFORMATION
            // ============================================
            $table->string('student_email')->nullable();
            $table->string('student_phone', 20)->nullable();
            $table->text('permanent_address')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            
            // ============================================
            // MEDICAL INFORMATION (Permanent records)
            // ============================================
            $table->text('medical_conditions')->nullable();
            $table->text('allergies')->nullable();
            $table->text('special_needs')->nullable();
            $table->text('disabilities')->nullable();
            
            // ============================================
            // MEDIA
            // ============================================
            $table->string('student_photo')->nullable();
            // $table->string('birth_certificate')->nullable();
            // $table->string('cnic_b_form_copy')->nullable();
            
            // ============================================
            // STATUS
            // ============================================
            $table->enum('status', ['active', 'inactive', 'deceased'])->default('active');
            $table->text('remarks')->nullable();
            $table->json('settings')->nullable();
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // Indexes
            $table->index('student_unique_id');
            $table->index('cnic_b_form');
            $table->index('status');
            $table->index(['first_name', 'last_name', 'date_of_birth']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};






