<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feeding_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->string('feed_type', 32); // dry_food, wet_food, raw, homemade, treat, water, supplement
            $table->dateTime('fed_at');
            $table->decimal('amount_grams', 7, 1)->nullable();
            $table->decimal('amount_ml', 7, 1)->nullable();
            $table->string('brand')->nullable();
            $table->string('food_name')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['pet_id', 'fed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feeding_logs');
    }
};
