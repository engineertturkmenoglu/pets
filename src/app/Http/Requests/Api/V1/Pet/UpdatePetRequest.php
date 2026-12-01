<?php

namespace App\Http\Requests\Api\V1\Pet;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'species' => ['sometimes', Rule::in(['dog', 'cat', 'bird', 'rodent', 'reptile', 'fish'])],
            'breed' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:32'],
            'weight_kg' => ['nullable', 'numeric'],
            'is_neutered' => ['boolean'],
            'allergies' => ['nullable', 'array'],
            'current_medications' => ['nullable', 'array'],
            'notes' => ['nullable', 'string'],
            'breed_standard_id' => [
                'nullable',
                'integer',
                Rule::exists('breed_standards', 'id')->where(
                    fn ($q) => $q->where('species', $this->route('pet')->species)
                ),
            ],
        ];
    }
}
