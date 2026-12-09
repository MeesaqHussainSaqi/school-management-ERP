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
        Schema::create('class_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('subject_id');
            $table->string('academic_year');
            $table->unsignedInteger('total_marks')->default(100);
            $table->unsignedInteger('passing_marks')->default(33);
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->boolean('is_mandatory')->default(true);
            $table->integer('display_order')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->unique(['class_id', 'subject_id', 'academic_year'], 'class_subjects_unique');
            $table->index('campus_id');
            $table->index('class_id');
            $table->index('subject_id');
            $table->index('teacher_id');
            $table->index('academic_year');
            $table->index('status');
            $table->index(['class_id', 'academic_year'], 'class_subjects_class_id_academic_year_index');
            $table->index(['campus_id', 'academic_year'], 'class_subjects_campus_id_academic_year_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_subjects');
    }
};
