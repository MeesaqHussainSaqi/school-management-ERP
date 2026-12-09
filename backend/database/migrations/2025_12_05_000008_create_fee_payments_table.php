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
        Schema::create('fee_payments', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('student_enrollment_id');
            $table->unsignedBigInteger('fee_invoice_id')->nullable(); // Can be null for advance payments
            
            // ============================================
            // RECEIPT DETAILS
            // ============================================
            $table->string('receipt_number', 50);
            $table->date('payment_date');
            $table->decimal('amount_received', 12, 2);
            
            // ============================================
            // ADVANCE PAYMENT TRACKING
            // ============================================
            $table->boolean('is_advance')->default(false);
            $table->decimal('advance_balance', 12, 2)->default(0.00); // Remaining advance
            $table->decimal('advance_applied_amount', 12, 2)->default(0.00); // Amount used
            
            // ============================================
            // PAYMENT METHOD
            // ============================================
            $table->enum('payment_method', [
                'cash',
                'cheque',
                'bank_transfer',
                'online',
                'card',
                'upi',
                'wallet',
                'other'
            ])->default('cash');
            
            $table->string('transaction_reference', 100)->nullable(); // Bank/Online transaction ID// Points to autopay_charge_attempts.id for now (Stripe). Future gateways resolve
            // this against their own attempt/transaction table via payment_gateway.
            $table->string('gateway_transaction_id', 100)->nullable();
            
            // ============================================
            // CHEQUE DETAILS
            // ============================================
            $table->string('cheque_number', 50)->nullable();
            $table->date('cheque_date')->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_branch', 100)->nullable();
            
            // ============================================
            // ADDITIONAL DETAILS
            // ============================================
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('received_by')->nullable(); // Staff who received
            
            // ============================================
            // STATUS
            // ============================================
            $table->enum('status', [
                'pending',
                'completed',
                'failed',
                'bounced',
                'refunded',
                'cancelled'
            ])->default('pending');
            
            // ============================================
            // BOUNCE HANDLING
            // ============================================
            $table->timestamp('bounced_at')->nullable();
            $table->text('bounce_reason')->nullable();
            $table->decimal('bounce_charges', 10, 2)->default(0.00);
            
            // ============================================
            // REFUND HANDLING
            // ============================================
            $table->decimal('refund_amount', 12, 2)->default(0.00);
            $table->date('refund_date')->nullable();
            $table->text('refund_reason')->nullable();
            $table->enum('refund_mode', [
                'cash',
                'cheque',
                'bank_transfer',
                'adjustment'
            ])->nullable();
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->unique(['school_id', 'receipt_number']);
            $table->index(['student_enrollment_id', 'status']);
            $table->index(['payment_date', 'status']);
            $table->index('fee_invoice_id');
            $table->index(['is_advance', 'advance_balance']);
            $table->index(['school_id', 'campus_id', 'payment_date']);});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_payments');
    }
};