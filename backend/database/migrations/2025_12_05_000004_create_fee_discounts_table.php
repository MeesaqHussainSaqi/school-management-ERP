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
        Schema::create('fee_discounts', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('campus_id')->nullable();
            
            // ============================================
            // DISCOUNT DETAILS
            // ============================================
            $table->string('name', 100); // e.g., "Sibling Discount"
            $table->string('code', 20); // Unique code
            
            $table->enum('discount_type', [
                'percentage',
                'fixed_amount',
                'full_waiver'
            ])->default('percentage');
            
            $table->decimal('discount_value', 10, 2)->default(0.00); // Percentage or fixed amount
            
            $table->enum('category', [
                'scholarship',
                'sibling',
                'staff_ward',
                'merit',
                'need_based',
                'early_bird',
                'other'
            ])->default('other');
            
            // ============================================
            // APPLICABILITY
            // ============================================
            $table->json('applicable_fee_type_ids')->nullable(); // Array of fee_type_ids (null = all)
            $table->decimal('max_discount_amount', 12, 2)->nullable(); // Maximum cap
            $table->boolean('requires_approval')->default(false);
            
            // ============================================
            // VALIDITY
            // ============================================
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            
            // ============================================
            // ADDITIONAL DETAILS
            // ============================================
            $table->text('description')->nullable();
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
            $table->unique(['school_id', 'code']);
            $table->index(['school_id', 'status']);
            $table->index(['school_id', 'category']);
            $table->index(['valid_from', 'valid_to']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_discounts');
    }
};

