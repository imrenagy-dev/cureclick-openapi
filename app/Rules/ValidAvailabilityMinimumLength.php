<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidAvailabilityMinimumLength implements ValidationRule
{
    public function __construct(private readonly string $startsAt)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $start = new \DateTimeImmutable($this->startsAt);
        $end   = new \DateTimeImmutable($value);

        if (($end->getTimestamp() - $start->getTimestamp()) < 30 * 60) {
            $fail('The :attribute must be at least 30 minutes after starts at.');
        }
    }
}
