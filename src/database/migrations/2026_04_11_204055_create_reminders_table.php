<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['vaccination', 'medication', 'checkup', 'grooming']);
            $table->string('title');
            $table->date('due_date');
            $table->boolean('is_sent')->default(false);
            $table->boolean('is_completed')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'due_date', 'is_sent']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
