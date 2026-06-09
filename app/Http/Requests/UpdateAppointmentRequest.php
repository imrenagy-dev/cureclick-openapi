<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Appointment;
use Illuminate\Validation\Rule;

/** @property Appointment $appointment */
class UpdateAppointmentRequest extends FormRequest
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
            'appointment_id' => ['sometimes', 'required', 'integer', 'exists:availabilities,id'],
            'status' => [
                'sometimes',
                'in:pending,confirmed,completed,cancelled',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (!$this->appointment->canTransitionTo($value)) {
                        $fail('Invalid status transition from ' . $this->appointment->status . '.');
                    }
                },
            ],
            'cancel_reason' => [
                Rule::requiredIf($this->isCancelling()),
                'nullable', 'string', 'max:500',
            ],
        ];
    }

    private function isCancelling(): bool
    {
        return $this->input('status') === 'cancelled'
            && $this->appointment->canTransitionTo('cancelled');
    }
}
