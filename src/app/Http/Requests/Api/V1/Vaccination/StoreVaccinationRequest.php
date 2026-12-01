<?php

namespace App\Http\Requests\Api\V1\Vaccination;

use Illuminate\Foundation\Http\FormRequest;

class StoreVaccinationRequest extends FormRequest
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
            'vaccine_name' => ['required', 'string', 'max:255'],
            'administered_date' => ['nullable', 'date'],
            'next_due_date' => ['nullable', 'date', 'after_or_equal:administered_date'],
            'veterinarian_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
