<?php

namespace App\Http\Resources\V1;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Pet */
class PetResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'species' => $this->species,
            'breed_standard_id' => $this->breed_standard_id,
            'breed' => $this->breed,
            'birth_date' => $this->birth_date?->format('Y-m-d'),
            'gender' => $this->gender,
            'weight_kg' => $this->weight_kg,
            'is_neutered' => $this->is_neutered,
            'allergies' => $this->allergies,
            'current_medications' => $this->current_medications,
            'photo_url' => $this->photo_url,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
