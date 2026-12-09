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
        Schema::create('fee_invoices', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('student_enrollment_id');
            
            // ============================================
            // INVOICE DETAILS
            // ============================================
            $table->string('invoice_number', 50);
            $table->date('invoice_date');
            $table->date('due_date');
            $table->string('billing_month', 20);

             
            // $table->date('billing_period_start');
            // $table->date('billing_period_end');
            
            // ============================================
            // AMOUNT BREAKDOWN
            // ============================================
            $table->decimal('subtotal', 12, 2)->default(0.00); // Total before discounts
            $table->decimal('total_item_discount', 12, 2)->default(0.00); // Sum of item discounts
            
            // Invoice-level manual discount
            $table->decimal('manual_discount_amount', 12, 2)->default(0.00);
            $table->text('manual_discount_reason')->nullable();
            $table->unsignedBigInteger('manual_discount_approved_by')->nullable();
            
            $table->decimal('late_fee', 12, 2)->default(0.00); // Total late fees
            
            // Adjustments
            $table->decimal('adjustment_amount', 12, 2)->default(0.00); // Any adjustments (+/-)
            $table->text('adjustment_reason')->nullable();
            
            $table->decimal('total_amount', 12, 2); // Final invoice amount
            
            // ============================================
            // ADVANCE PAYMENT
            // ============================================
            $table->decimal('advance_applied', 12, 2)->default(0.00); // Advance applied
            
            // ============================================
            // PAYMENT TRACKING
            // ============================================
            $table->decimal('paid_amount', 12, 2)->default(0.00);
            $table->decimal('balance_amount', 12, 2);
            
            // ============================================
            // STATUS
            // ============================================
            $table->enum('status', [
                'draft',
                'sent',
                'partial',
                'paid',
                'overdue',
                'cancelled',
                'void'
            ])->default('draft');
            
            // ============================================
            // ADDITIONAL DETAILS
            // ============================================
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('generated_by')->nullable();
            $table->timestamp('sent_at')->nullable();
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->unique(['school_id', 'invoice_number']);
            $table->index(['student_enrollment_id', 'status']);
            $table->index(['due_date', 'status']);
            $table->index(['school_id', 'campus_id', 'invoice_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_invoices');
    }
};

