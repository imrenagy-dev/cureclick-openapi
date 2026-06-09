<?php

namespace App\Rules;

use App\Services\AvailabilityServiceInterface;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoOverlappingAvailability implements ValidationRule
{
    public function __construct(
        private readonly int $doctorId,
        private readonly string $startsAt,
        private readonly AvailabilityServiceInterface $availabilityService,
    )
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->availabilityService->hasOverlappingAvailability($this->doctorId, $this->startsAt, $value)) {
            $fail('The doctor already has an availability that overlaps this time range.');
        }
    }
}
