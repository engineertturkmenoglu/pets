<?php

namespace App\Http\Requests\Api\V1\Veterinarian;

use Illuminate\Foundation\Http\FormRequest;

class NearbyVeterinariansRequest extends FormRequest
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
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'radius_km' => ['sometimes', 'numeric', 'min:0.5', 'max:200'],
        ];
    }
}
