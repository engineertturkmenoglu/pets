<?php

namespace App\Http\Requests\Api\V1\Reminder;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReminderRequest extends FormRequest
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
            'pet_id' => ['required', 'integer', 'exists:pets,id'],
            'type' => ['required', Rule::in(['vaccination', 'medication', 'checkup', 'grooming'])],
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
        ];
    }
}
