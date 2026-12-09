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
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('class_id');
            
            // ============================================
            // STRUCTURE DETAILS
            // ============================================
            $table->string('academic_year', 20); // e.g., "2024-2025"
            $table->string('name', 100); // e.g., "Class 5 Fee Structure 2024"
            $table->text('description')->nullable();
            
            // ============================================
            // VALIDITY PERIOD
            // ============================================
            $table->date('effective_from');
            $table->date('effective_to');
            
            // ============================================
            // COMPUTED TOTALS
            // ============================================
            $table->decimal('total_annual_amount', 12, 2)->default(0.00); // Sum of all items
            
            // ============================================
            // STATUS
            // ============================================
            $table->enum('status', ['draft', 'active', 'inactive', 'archived'])->default('draft');
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->index(['school_id', 'campus_id', 'class_id', 'academic_year'], 'fee_structures_lookup');
            $table->index(['school_id', 'status']);
            $table->index('academic_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_structures');
    }
};

