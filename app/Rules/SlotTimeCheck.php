<?php

namespace App\Rules;

use App\Services\AppointmentServiceInterface;
use App\Services\AvailabilityServiceInterface;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SlotTimeCheck implements ValidationRule
{
    public function __construct(
        private readonly int $availabilityId,
        private readonly string $startTime,
        private readonly int $patientId,
        private readonly AvailabilityServiceInterface $availabilityService,
        private readonly AppointmentServiceInterface $appointmentService
    )
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$this->availabilityService->isValidSlotTime($this->availabilityId, $this->startTime, $value)) {
            $fail('The appointment slot time is invalid.');
        }

        if (!$this->availabilityService->isWithinAvailabilityWindow($this->availabilityId, $this->startTime, $value)) {
            $fail('The appointment time must fall within the availability window.');
        }

        if (!$this->appointmentService->isFreeAppointmentSlot($this->availabilityId, $this->startTime, $value)) {
            $fail('This appointment is not available.');
        }

        if ($this->appointmentService->hasPatientAppointInThisWindow($this->patientId, $this->startTime, $value)) {
            $fail('You already have an appointment in this window.');
        }
    }
}
