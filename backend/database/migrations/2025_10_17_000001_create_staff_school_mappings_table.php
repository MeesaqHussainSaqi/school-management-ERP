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
        Schema::create('staff_school_mappings', function (Blueprint $table) {
            $table->id();

            // Core references
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('campus_id');
            $table->string('school_email')->nullable()->unique();
            $table->unsignedBigInteger('designation_id');


            // Assignment attributes
            $table->enum('employment_type',['full_time','part_time','contract'])->nullable(); // e.g., full_time/part_time/contract
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->enum('status', ['active', 'inactive', 'on_leave', 'suspended'])->default('active');

            // Indexes & constraints
            $table->unique(['user_id', 'school_id', 'campus_id'], 'uniq_user_school_campus');
            $table->index('user_id');
            $table->index('school_id');
            $table->index('campus_id');
            $table->index('designation_id');

            // Timestamps & soft deletes
            $table->timestamps();
            $table->softDeletes();
            
            AddDefaultColumns($table);

            // Foreign keys (kept commented to match existing convention)
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            // $table->foreign('campus_id')->references('id')->on('school_campuses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_school_mappings');
    }
};


