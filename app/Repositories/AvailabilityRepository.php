<?php

namespace App\Repositories;

use App\Http\Requests\StoreAvailabilityRequest;
use App\Models\Availability;
use Illuminate\Support\Collection;

class AvailabilityRepository implements AvailabilityRepositoryInterface
{
    public function getAvailabilities(): Collection
    {
        return Availability::all();
    }

    public function createAvailabilityByRequest(StoreAvailabilityRequest $request, Availability $availability): Availability
    {
        return $availability->create($request->validated());
    }

    public function hasOverlappingAvailability(int $doctorId, string $startsAt, string $endsAt): bool
    {
        return Availability::where('doctor_id', $doctorId)
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();
    }

    public function isWithinAvailabilityWindow(int $availabilityId, string $startTime, string $endTime): bool
    {
        return Availability::where('id', $availabilityId)
            ->where('starts_at', '<=', $startTime)
            ->where('ends_at', '>=', $endTime)
            ->exists();
    }

    public function isValidSlotTime(int $availabilityId, string $startTime, string $endTime): bool
    {
        $slotMinutes = (int) Availability::where('id', $availabilityId)->value('slot');
        $diff = (new \DateTimeImmutable($startTime))->diff(new \DateTimeImmutable($endTime));
        $diffInMinutes = $diff->h * 60 + $diff->i;
        return $slotMinutes === $diffInMinutes;
    }
}
