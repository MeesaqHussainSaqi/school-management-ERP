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
        Schema::create('student_advance_ledger', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('student_enrollment_id');
            $table->unsignedBigInteger('fee_payment_id')->nullable(); // Source payment (for credit)
            $table->unsignedBigInteger('fee_invoice_id')->nullable(); // Applied invoice (for debit)
            
            // ============================================
            // TRANSACTION DETAILS
            // ============================================
            $table->enum('transaction_type', [
                'credit',  // Deposit/advance received
                'debit'    // Applied to invoice
            ]);
            
            $table->decimal('amount', 12, 2); // Transaction amount
            $table->decimal('balance_after', 12, 2); // Running balance after transaction
            
            // ============================================
            // ADDITIONAL DETAILS
            // ============================================
            $table->text('description')->nullable();
            $table->date('transaction_date');
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->index(['student_enrollment_id', 'transaction_date'],'alloc_enroll_transdate_idx');
            $table->index('fee_payment_id');
            $table->index('fee_invoice_id');
            $table->index('transaction_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_advance_ledger');
    }
};

