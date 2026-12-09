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
        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('student_profile_id');
            $table->unsignedBigInteger('enrollment_id')->nullable(); // If document is enrollment-specific
            
            // ============================================
            // DOCUMENT DETAILS
            // ============================================
            $table->string('document_type'); // e.g., "birth_certificate", "marksheet", "transfer_certificate"
            // $table->string('document_title');
            $table->text('document_description')->nullable();
            $table->string('document_number')->nullable(); // Certificate/Document number
            
            // ============================================
            // FILE INFORMATION
            // ============================================
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type')->nullable(); // pdf, jpg, png, etc.
            $table->integer('file_size')->nullable(); // in bytes
            
            // ============================================
            // VALIDITY
            // ============================================
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('issued_by')->nullable();
            
            // ============================================
            // VERIFICATION
            // ============================================
            $table->boolean('is_verified')->default(false);
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->date('verified_date')->nullable();
            $table->text('verification_remarks')->nullable();
            
            // ============================================
            // STATUS
            // ============================================
            $table->enum('status', ['active', 'expired', 'replaced', 'archived'])->default('active');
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
            $table->index('enrollment_id');
            $table->index('document_type');
            $table->index('status');
            $table->index('is_verified');
            
            // Foreign keys
            // $table->foreign('student_profile_id')->references('id')->on('student_profiles')->onDelete('cascade');
            // $table->foreign('enrollment_id')->references('id')->on('student_enrollments')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_documents');
    }
};






