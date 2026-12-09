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
        Schema::create('campuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->string('name'); // e.g., "Karachi Campus"
            $table->string('campus_code')->unique(); // e.g., "DPS_KAR_001"
            $table->enum('campus_type', ['Primary', 'Middle', 'Secondary', 'High Secondary'])->default('High Secondary')->nullable();
            $table->boolean('is_main_campus')->default(false);
            
            // Contact Information
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            
            // Address Information
            $table->text('address')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            
            $table->integer('classroom_count')->nullable();
            
            $table->date('established_date')->nullable();
            $table->string('time_zone')->nullable();
            $table->enum('date_format', ['DD/MM/YYYY', 'MM/DD/YYYY', 'YYYY/MM/DD'])->default('DD/MM/YYYY');
            $table->enum('status', ['active', 'inactive', 'under_construction', 'suspended', 'closed'])->default('active');
            
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // Audit trail fields
            
            // Foreign keys
            // $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            // $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            // $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            // $table->foreign('deleted_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campuses');
    }
};

