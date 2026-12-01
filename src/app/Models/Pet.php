<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'species',
        'breed',
        'birth_date',
        'gender',
        'weight_kg',
        'is_neutered',
        'allergies',
        'current_medications',
        'photo_url',
        'notes',
        'breed_standard_id',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'weight_kg' => 'decimal:3',
            'is_neutered' => 'boolean',
            'allergies' => 'array',
            'current_medications' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function breedStandard(): BelongsTo
    {
        return $this->belongsTo(BreedStandard::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class);
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    /** Türkçe tür adı (prompt / UI). */
    public function speciesLabelTr(): string
    {
        return match ($this->species) {
            'dog' => 'Köpek',
            'cat' => 'Kedi',
            'bird' => 'Kuş',
            'rodent' => 'Kemirgen',
            'reptile' => 'Sürüngen',
            'fish' => 'Balık',
            default => $this->species ?? '—',
        };
    }

    /**
     * Serbest metin ırk veya seçilen ırk standardı adı (AI bağlamı için).
     */
    public function breedLabelForPrompt(): string
    {
        $this->loadMissing('breedStandard');
        $manual = trim((string) ($this->breed ?? ''));
        if ($manual !== '') {
            return $manual;
        }
        if ($this->breedStandard) {
            $bs = $this->breedStandard;
            $label = $bs->name_tr;
            if ($bs->name_en) {
                $label .= ' ('.$bs->name_en.')';
            }

            return $label;
        }

        return 'Belirtilmemiş';
    }
}
