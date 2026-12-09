<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * NOTE: All amount fields in this table are IMMUTABLE SNAPSHOTS
     * frozen at invoice creation time. Even if fee structures change,
     * historical invoices remain accurate.
     *
     * EXCEPTION: paid_amount, balance_amount, status are MUTABLE —
     * updated atomically each time a payment is recorded against this item.
     */
    public function up(): void
    {
        Schema::create('fee_invoice_items', function (Blueprint $table) {
            $table->id();

            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('fee_invoice_id');
            $table->unsignedBigInteger('fee_structure_item_id');        // direct link to fee template
            $table->unsignedBigInteger('fee_type_id');                  // for quick lookup
            $table->unsignedBigInteger('fee_concession_id')->nullable(); // concession applied at generation time (if any)

            // ============================================
            // BILLING PERIOD
            // ============================================
            // $table->enum('billing_cycle', ['one_time', 'monthly', 'quarterly', 'semi_annually', 'annually'])->default('monthly');
            // $table->date('billing_period_start');
            // $table->date('billing_period_end');
            $table->integer('installment_number')->default(1);

            // ============================================
            // SNAPSHOT FIELDS (IMMUTABLE)
            // ============================================
            $table->string('description', 255);
            $table->decimal('original_amount', 12, 2);
            $table->decimal('proration_factor', 5, 4)->default(1.0000);
            $table->decimal('prorated_amount', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0.00);
            $table->decimal('late_fee_amount', 12, 2)->default(0.00);
            $table->decimal('net_amount', 12, 2);                       // prorated_amount - discount_amount + late_fee_amount

            // ============================================
            // MUTABLE LEDGER FIELDS (updated on each payment)
            // ============================================
            $table->decimal('paid_amount', 12, 2)->default(0.00);
            $table->decimal('balance_amount', 12, 2);                   // net_amount - paid_amount
            $table->enum('status', ['pending', 'partial', 'paid', 'overdue', 'waived', 'cancelled'])->default('pending');

            // ============================================
            // WAIVER (filled if status = waived)
            // ============================================
            $table->text('waiver_reason')->nullable();
            $table->unsignedBigInteger('waiver_approved_by')->nullable();
            $table->date('waiver_date')->nullable();

            // ============================================
            // DISPLAY
            // ============================================
            $table->integer('display_order')->default(0);

            // ============================================
            // TIMESTAMPS
            // ============================================
            $table->timestamps();

            // ============================================
            // INDEXES
            // ============================================
            $table->unique(['fee_invoice_id', 'fee_structure_item_id'], 'fee_invoice_items_unique');
            $table->index('fee_invoice_id');
            $table->index('fee_structure_item_id');
            $table->index('fee_type_id');
            $table->index('fee_concession_id');
            $table->index('status');
            $table->index('display_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_invoice_items');
    }
};