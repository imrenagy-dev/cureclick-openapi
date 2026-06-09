<?php

namespace App\Http\Requests;

use App\Rules\NoOverlappingAvailability;
use App\Rules\ValidAvailabilityMinimumLength;
use App\Services\AvailabilityServiceInterface;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAvailabilityRequest extends FormRequest
{
    public function __construct(private readonly AvailabilityServiceInterface $availabilityService)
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
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at', ...$this->endsAtRules()],
            'slot' => ['required', 'integer', 'min:30'],
        ];
    }

    private function endsAtRules(): array
    {
        $startsAt = $this->input('starts_at', '');
        $doctorId = (int)$this->input('doctor_id', 0);

        return [
            new ValidAvailabilityMinimumLength($startsAt),
            new NoOverlappingAvailability($doctorId, $startsAt, $this->availabilityService),
        ];
    }
}
