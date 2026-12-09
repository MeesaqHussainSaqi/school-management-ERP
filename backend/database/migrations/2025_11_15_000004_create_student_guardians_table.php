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
        Schema::create('student_guardians', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('student_profile_id');
            
            // ============================================
            // GUARDIAN INFORMATION
            // ============================================
            $table->string('guardian_name');
            $table->enum('relation', [
                'father',
                'mother',
                'grandfather',
                'grandmother',
                'uncle',
                'aunt',
                'brother',
                'sister',
                'guardian',
                'other'
            ])->default('father');
            
            $table->enum('guardian_type', ['primary', 'secondary', 'emergency'])->default('primary');
            $table->boolean('is_primary_contact')->default(false);
            
            // ============================================
            // IDENTIFICATION
            // ============================================
            $table->string('cnic')->nullable();
            $table->string('passport_number')->nullable();
            $table->string('nationality')->nullable();
            
            // ============================================
            // CONTACT DETAILS
            // ============================================
            $table->string('phone', 20);
            $table->string('alternate_phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('whatsapp', 20)->nullable();
            
            // ============================================
            // PROFESSIONAL DETAILS
            // ============================================
            $table->string('occupation')->nullable();
            $table->string('employer_name')->nullable();
            $table->string('office_address')->nullable();
            $table->string('office_phone', 20)->nullable();
            $table->decimal('monthly_income', 10, 2)->nullable();
            
            // ============================================
            // ADDRESS
            // ============================================
            $table->text('residential_address')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            
            // ============================================
            // ADDITIONAL
            // ============================================
            $table->enum('education_level', [
                'primary',
                'secondary',
                'intermediate',
                'bachelors',
                'masters',
                'phd',
                'other'
            ])->nullable();
            
            $table->boolean('can_pickup_student')->default(false);
            $table->boolean('is_authorized_for_decisions')->default(false);
            $table->boolean('receive_notifications')->default(true);
            
            $table->string('photo')->nullable();
            $table->string('cnic_copy')->nullable();
            
            // ============================================
            // STATUS
            // ============================================
            $table->enum('status', ['active', 'inactive', 'deceased'])->default('active');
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
            $table->index('student_profile_id');
            $table->index('cnic');
            $table->index('phone');
            $table->index('guardian_type');
            $table->index(['student_profile_id', 'guardian_type']);
            
            // Foreign keys
            // $table->foreign('student_profile_id')->references('id')->on('student_profiles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_guardians');
    }
};






