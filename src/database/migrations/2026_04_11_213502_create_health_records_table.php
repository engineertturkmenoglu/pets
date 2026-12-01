<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->string('type', 64);
            $table->date('record_date');
            $table->string('title');
            $table->text('notes')->nullable();
            $table->decimal('weight_kg', 6, 3)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['pet_id', 'type', 'record_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_records');
    }
};
