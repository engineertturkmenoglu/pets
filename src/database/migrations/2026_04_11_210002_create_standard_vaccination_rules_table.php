<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standard_vaccination_rules', function (Blueprint $table) {
            $table->id();
            $table->string('species', 32);
            $table->foreignId('breed_standard_id')->nullable()->constrained()->nullOnDelete();
            $table->string('rule_key', 64);
            $table->string('label_tr');
            $table->unsignedSmallInteger('weeks_from_birth');
            $table->json('match_keywords')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['species', 'breed_standard_id']);
            $table->unique(['species', 'rule_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standard_vaccination_rules');
    }
};
