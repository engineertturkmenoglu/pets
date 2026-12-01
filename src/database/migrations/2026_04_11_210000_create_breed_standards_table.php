<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('breed_standards', function (Blueprint $table) {
            $table->id();
            $table->string('species', 32);
            $table->string('slug', 64)->unique();
            $table->string('name_tr');
            $table->string('name_en')->nullable();
            $table->string('size_category', 24)->nullable();
            $table->boolean('is_generic_template')->default(false);
            $table->decimal('adult_weight_male_kg_min', 6, 2)->nullable();
            $table->decimal('adult_weight_male_kg_max', 6, 2)->nullable();
            $table->decimal('adult_weight_female_kg_min', 6, 2)->nullable();
            $table->decimal('adult_weight_female_kg_max', 6, 2)->nullable();
            $table->unsignedSmallInteger('height_cm_male_min')->nullable();
            $table->unsignedSmallInteger('height_cm_male_max')->nullable();
            $table->unsignedSmallInteger('height_cm_female_min')->nullable();
            $table->unsignedSmallInteger('height_cm_female_max')->nullable();
            $table->unsignedTinyInteger('life_expectancy_years_min')->nullable();
            $table->unsignedTinyInteger('life_expectancy_years_max')->nullable();
            $table->text('growth_notes_tr')->nullable();
            $table->text('source_disclaimer_tr')->nullable();
            $table->timestamps();

            $table->index(['species', 'size_category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('breed_standards');
    }
};
