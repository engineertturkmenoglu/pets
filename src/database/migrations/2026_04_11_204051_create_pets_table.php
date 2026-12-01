<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('species', ['dog', 'cat', 'bird', 'rodent', 'reptile', 'fish']);
            $table->string('breed')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender')->nullable();
            $table->decimal('weight_kg', 8, 3)->nullable();
            $table->boolean('is_neutered')->default(false);
            $table->json('allergies')->nullable();
            $table->json('current_medications')->nullable();
            $table->string('photo_url')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'species']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
