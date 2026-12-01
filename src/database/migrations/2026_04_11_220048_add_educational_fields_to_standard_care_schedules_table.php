<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('standard_care_schedules', function (Blueprint $table) {
            $table->string('importance', 16)->default('high')->after('interval_days');
            $table->text('why_tr')->nullable()->after('description_tr');
            $table->text('how_tr')->nullable()->after('why_tr');
            $table->text('symptoms_tr')->nullable()->after('how_tr');
            $table->text('tips_tr')->nullable()->after('symptoms_tr');
            $table->text('warning_tr')->nullable()->after('tips_tr');
            $table->string('season_note_tr')->nullable()->after('warning_tr');
            $table->string('age_note_tr')->nullable()->after('season_note_tr');
            $table->string('category', 32)->default('health')->after('care_type');
        });
    }

    public function down(): void
    {
        Schema::table('standard_care_schedules', function (Blueprint $table) {
            $table->dropColumn([
                'importance', 'why_tr', 'how_tr', 'symptoms_tr',
                'tips_tr', 'warning_tr', 'season_note_tr', 'age_note_tr', 'category',
            ]);
        });
    }
};
