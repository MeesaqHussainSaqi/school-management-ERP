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
        Schema::create('fee_payment_distributions', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('fee_payment_id');
            // $table->unsignedBigInteger('student_fee_allocation_id');
            $table->unsignedBigInteger('fee_invoice_item_id'); // Link to specific invoice item
            
            // ============================================
            // ALLOCATION DETAILS
            // ============================================
            $table->decimal('amount_applied', 12, 2); // Amount applied to this allocation
            
            // ============================================
            // TIMESTAMPS
            // ============================================
            $table->timestamps();
            
            // ============================================
            // INDEXES
            // ============================================
            $table->index('fee_payment_id');
            // $table->index('student_fee_allocation_id');
            $table->index('fee_invoice_item_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_payment_distributions');
    }
};

