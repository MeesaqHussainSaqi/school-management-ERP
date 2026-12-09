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
        Schema::create('student_transfers', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('student_profile_id');
            $table->unsignedBigInteger('from_enrollment_id')->nullable();
            $table->unsignedBigInteger('to_enrollment_id')->nullable();
            
            // ============================================
            // FROM DETAILS
            // ============================================
            $table->unsignedBigInteger('from_school_id')->nullable();
            $table->unsignedBigInteger('from_campus_id')->nullable();
            $table->unsignedBigInteger('from_class_id')->nullable();
            $table->unsignedBigInteger('from_section_id')->nullable();
            
            // ============================================
            // TO DETAILS
            // ============================================
            $table->unsignedBigInteger('to_school_id')->nullable();
            $table->unsignedBigInteger('to_campus_id')->nullable();
            $table->unsignedBigInteger('to_class_id')->nullable();
            $table->unsignedBigInteger('to_section_id')->nullable();
            
            // ============================================
            // TRANSFER DETAILS
            // ============================================
            $table->enum('transfer_type', [
                'school_to_school',     // Between different schools
                'campus_to_campus',     // Between campuses (same school)
                'class_to_class',       // Between classes (same campus)
                'section_to_section'    // Between sections (same class)
            ]);
            
            $table->date('transfer_date');
            $table->date('effective_date')->nullable();
            $table->string('transfer_certificate_number')->nullable();
            
            // ============================================
            // REASON & APPROVAL
            // ============================================
            $table->text('transfer_reason');
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed', 'cancelled'])->default('pending');
            
            $table->unsignedBigInteger('requested_by')->nullable(); // User who requested
            $table->unsignedBigInteger('approved_by')->nullable(); // User who approved
            $table->date('approved_date')->nullable();
            $table->text('approval_remarks')->nullable();
            
            // ============================================
            // CLEARANCE
            // ============================================
            $table->boolean('fee_cleared')->default(false);
            $table->boolean('library_cleared')->default(false);
            $table->boolean('hostel_cleared')->default(false);
            $table->boolean('transport_cleared')->default(false);
            $table->text('clearance_remarks')->nullable();
            
            // ============================================
            // DOCUMENTS
            // ============================================
            $table->string('transfer_certificate')->nullable();
            $table->string('character_certificate')->nullable();
            $table->json('other_documents')->nullable();
            
            // ============================================
            // ADDITIONAL
            // ============================================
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
            $table->index('from_enrollment_id');
            $table->index('to_enrollment_id');
            $table->index('from_school_id');
            $table->index('to_school_id');
            $table->index('transfer_date');
            $table->index('status');
            
            // Foreign keys
            // $table->foreign('student_profile_id')->references('id')->on('student_profiles')->onDelete('cascade');
            // $table->foreign('from_enrollment_id')->references('id')->on('student_enrollments')->onDelete('set null');
            // $table->foreign('to_enrollment_id')->references('id')->on('student_enrollments')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_transfers');
    }
};






