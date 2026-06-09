<?php

namespace App\Http\Requests;

use App\Rules\SlotTimeCheck;
use App\Services\AppointmentServiceInterface;
use App\Services\AvailabilityServiceInterface;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function __construct(
        private readonly AvailabilityServiceInterface $availabilityService,
        private readonly AppointmentServiceInterface $appointmentService
    )
    {
        parent::__construct();
    }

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
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'availability_id' => ['required', 'integer', 'exists:availabilities,id'],
            'start_time' => ['required', 'date', 'after:now'],
            'end_time' => ['required', 'date', 'after:start_time', ...$this->endTimeRules()],
        ];
    }

    /**
     * @return SlotTimeCheck[]
     */
    private function endTimeRules(): array
    {
        if (!$this->filled('availability_id') || !$this->filled('start_time') || !$this->filled('patient_id')) {
            return [];
        }

        return [
            new SlotTimeCheck(
                (int)$this->input('availability_id'),
                $this->input('start_time'),
                (int)$this->input('patient_id'),
                $this->availabilityService,
                $this->appointmentService
            ),
        ];
    }
}
