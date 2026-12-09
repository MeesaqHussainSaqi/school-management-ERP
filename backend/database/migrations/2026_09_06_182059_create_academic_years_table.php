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
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('campus_id');
            $table->string('year_label', 20);
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->enum('status', ['upcoming', 'active', 'completed', 'archived'])
                ->default('upcoming');
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes(); // adds deleted_at
            AddDefaultColumns($table);

            $table->unique(['campus_id', 'year_label'], 'academic_years_campus_id_year_label_unique');
            $table->index('campus_id', 'academic_years_campus_id_index');
            $table->index(['campus_id', 'is_current'], 'academic_years_campus_id_is_current_index');
            $table->index('status', 'academic_years_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_years');
    }
};
