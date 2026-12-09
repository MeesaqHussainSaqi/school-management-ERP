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
        Schema::create('fee_structure_items', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('fee_structure_id');
            $table->unsignedBigInteger('fee_type_id');
            $table->unsignedBigInteger('late_fee_rule_id')->nullable();
            
            // ============================================
            // AMOUNT DETAILS
            // ============================================
            $table->decimal('amount', 12, 2); // Fee amount per billing cycle
            $table->decimal('annual_amount', 12, 2)->default(0.00); // Total annual (computed)
            
            // ============================================
            // BILLING CYCLE
            // ============================================
            $table->enum('billing_cycle', [
                'One Time',
                'Annually',
                'Semi Annually',
                'Quarterly',
                'Monthly'
            ])->default('Monthly');
            $table->date('billing_period_start')->nullable();
            $table->date('billing_period_end')->nullable();
            $table->integer('due_day')->default(10); // Day of month when due (1-31)
            // $table->json('due_months')->nullable(); // [4,7,10,1] for quarterly
            
            // ============================================
            // FEE BEHAVIOR
            // ============================================
            // $table->boolean('is_mandatory')->default(true);
            
            // ============================================
            // LATE FEE CONFIGURATION
            // ============================================
            // $table->enum('late_fee_type', [
            //     'None',
            //     'Fixed Amount',
            //     'Percentage',
            //     'Daily Fixed',
            //     'Daily Percentage'
            // ])->default('none');
            
            // $table->decimal('late_fee_value', 10, 2)->default(0.00); // Amount or percentage
            $table->integer('late_fee_grace_days')->default(0); // Grace period
            // $table->decimal('max_late_fee', 10, 2)->nullable(); // Maximum cap
            
            // ============================================
            // PRORATION CONFIGURATION
            // ============================================
            $table->enum('proration_rule', [
                'none',
                'daily',
                'weekly',
                'half_month',
                'full_month'
            ])->default('none');
            
            // ============================================
            // PARTIAL PAYMENT
            // ============================================
            $table->decimal('min_payment_percentage', 5, 2)->default(100.00); // Minimum % payable
            // $table->boolean('prorate')->default(false);
            
            // ============================================
            // DISPLAY & STATUS
            // ============================================
            $table->integer('display_order')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->index(['fee_structure_id', 'status']);
            $table->index('fee_type_id');
            $table->index('display_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_structure_items');
    }
};

