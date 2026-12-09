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
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('campus_id');
            $table->string('academic_year');
            
            // ============================================
            // HOLIDAY DETAILS
            // ============================================
            $table->string('title');
            $table->date('start_date');
            $table->date('end_date')->nullable(); // For multi-day holidays
            
            $table->enum('holiday_type', [
                'national',    // National holiday
                'school',      // School-specific holiday
                'optional',    // Optional holiday
                'weekend',     // Weekend
                'exam'         // Exam/Study leave
            ])->default('school');
            
            $table->text('description')->nullable();
            $table->boolean('is_recurring')->default(false); // e.g., Weekly offs
            
            // ============================================
            // APPLIES TO
            // ============================================
            $table->json('applies_to_classes')->nullable(); // [1,2,3] or null for all classes
            $table->boolean('applies_to_all')->default(true);
            
            // ============================================
            // ADDITIONAL
            // ============================================
            $table->string('color_code')->nullable(); // For calendar display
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
            $table->index('start_date');
            $table->index('end_date');
            $table->index('holiday_type');
            $table->index('is_active');
            $table->index(['campus_id', 'academic_year']);
            $table->index(['campus_id', 'start_date', 'end_date']);
            $table->index(['start_date', 'end_date', 'is_active']);
            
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
        Schema::dropIfExists('holidays');
    }
};

