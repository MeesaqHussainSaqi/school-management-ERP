<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('campus_id');
            $table->string('name');
            $table->string('code');
            $table->text('description')->nullable();
            $table->enum('type', ['core', 'elective', 'co_curricular'])->default('core');
            $table->string('category')->nullable();
            $table->decimal('credit_hours', 5, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->unique(['campus_id', 'code'], 'subjects_campus_id_code_unique');
            $table->index('campus_id');
            $table->index('code');
            $table->index('is_active');
            $table->index(['campus_id', 'is_active'], 'subjects_campus_id_is_active_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};