<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandardCareSchedule extends Model
{
    protected $fillable = [
        'species', 'care_type', 'category', 'label_tr', 'interval_days',
        'importance', 'description_tr', 'why_tr', 'how_tr', 'symptoms_tr',
        'tips_tr', 'warning_tr', 'season_note_tr', 'age_note_tr', 'sort_order',
    ];
}
