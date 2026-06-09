<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Patient;
use Illuminate\Validation\Rule;

/** @property Patient $patient */
class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('patients', 'email')
                    ->ignore($this->patient->id),
            ],
            'phone_number' => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }
}
