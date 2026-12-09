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
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Dawn Public School"
            $table->string('school_code')->unique(); // e.g., "DPS"
            // $table->enum('school_type', ['primary', 'secondary', 'college'])->default('college');
            $table->unsignedBigInteger('country_id')->nullable();
            $table->string('registration_number')->nullable();
            $table->date('established_date')->nullable();
            $table->string('logo')->nullable();
            $table->string('website')->nullable();
            $table->string('central_email')->nullable();
            $table->string('central_phone', 20)->nullable();
            $table->enum('status', ['active', 'inactive', 'in_progress','sealed','terminated'])->default('active');
            $table->json('settings')->nullable(); // Organization-wide policies
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // Foreign keys for audit trail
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
        Schema::dropIfExists('schools');
    }
};

