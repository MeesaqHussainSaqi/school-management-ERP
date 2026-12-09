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
        Schema::create('late_fee_rules', function (Blueprint $table) {
            $table->id();
 
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('campus_id');
 
            /*
            |--------------------------------------------------------------------------
            | Rule Info
            |--------------------------------------------------------------------------
            */
 
            $table->string('name');
            // Example:
            // No Late Fee
            // Monthly Tuition Daily Fine
            // Transport Slab Fine
 
            $table->enum('type', [
                'Fixed Amount',
                'Percentage',
                'Daily Fixed Amount',
                'Daily Percentage',
                'Slab',
            ]);
 
            /*
            |--------------------------------------------------------------------------
            | Main Value
            |--------------------------------------------------------------------------
            */
 
            $table->decimal('value', 10, 2)->nullable();
 
            /*
            |--------------------------------------------------------------------------
            | Slab Settings
            |--------------------------------------------------------------------------
            */
 
            $table->json('slabs')->nullable();
 
            /*
            |--------------------------------------------------------------------------
            | Limits
            |--------------------------------------------------------------------------
            */
 
            $table->integer('max_days')->nullable();
            $table->decimal('max_limit', 10, 2)->nullable();
 
            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */
 
            $table->enum('status', [
                'active',
                'inactive',
                'deleted',
            ])->default('active');
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
