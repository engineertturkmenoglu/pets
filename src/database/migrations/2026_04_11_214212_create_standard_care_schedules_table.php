<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standard_care_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('species', 32);
            $table->string('care_type', 48); // deworming, flea_tick, vet_checkup, dental, grooming, ear_cleaning, nail_trim
            $table->string('label_tr');
            $table->unsignedSmallInteger('interval_days');
            $table->text('description_tr')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['species', 'care_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standard_care_schedules');
    }
};
