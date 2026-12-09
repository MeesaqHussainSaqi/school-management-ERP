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
        Schema::create('campus_events', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('campus_id');
            $table->string('academic_year')->nullable();
            
            // ============================================
            // EVENT DETAILS
            // ============================================
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date')->nullable();
            
            $table->enum('event_type', [
                'celebration',    // School celebrations
                'parents_day',    // Parents day
                'meeting',        // Meetings
                'sports',         // Sports events
                'exam',           // Exams
                'workshop',       // Workshops
                'other'           // Other events
            ])->default('other');
            
            $table->boolean('is_all_day')->default(false);
            
            // ============================================
            // DISPLAY SETTINGS
            // ============================================
            $table->string('color_code')->nullable(); // For calendar display
            
            // ============================================
            // APPLIES TO
            // ============================================
            $table->json('applies_to_classes')->nullable(); // [1,2,3] or null for all classes
            $table->boolean('applies_to_all')->default(true);
            
            // ============================================
            // ADDITIONAL
            // ============================================
            $table->boolean('is_recurring')->default(false);
            $table->enum('recurring_type', ['daily', 'weekly', 'monthly', 'yearly'])->nullable();
            $table->integer('recurring_interval')->nullable(); // Every X days/weeks/months
            $table->date('recurring_end_date')->nullable();
            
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
            $table->index('event_type');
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
        Schema::dropIfExists('campus_events');
    }
};

