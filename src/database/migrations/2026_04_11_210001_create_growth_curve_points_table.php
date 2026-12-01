<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growth_curve_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('breed_standard_id')->constrained()->cascadeOnDelete();
            $table->enum('sex', ['male', 'female', 'unisex']);
            $table->unsignedSmallInteger('age_weeks');
            $table->decimal('weight_kg_min', 7, 3)->nullable();
            $table->decimal('weight_kg_max', 7, 3)->nullable();
            $table->decimal('height_cm_min', 5, 2)->nullable();
            $table->decimal('height_cm_max', 5, 2)->nullable();
            $table->string('milestone_tr')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['breed_standard_id', 'age_weeks', 'sex']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_curve_points');
    }
};
