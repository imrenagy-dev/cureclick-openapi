<?php

namespace App\Services;

use App\Http\Requests\StoreAvailabilityRequest;
use App\Models\Availability;
use App\Repositories\AvailabilityRepositoryInterface;
use Illuminate\Support\Collection;

class AvailabilityService implements AvailabilityServiceInterface
{
    public function __construct(private readonly AvailabilityRepositoryInterface $availabilityRepository)
    {
    }

    public function getAvailabilities(): Collection
    {
        return $this->availabilityRepository->getAvailabilities();
    }

    public function createAvailabilityByRequest(StoreAvailabilityRequest $request, Availability $availability): Availability
    {
        return $this->availabilityRepository->createAvailabilityByRequest($request, $availability);
    }

    public function hasOverlappingAvailability(int $doctorId, string $startsAt, string $endsAt): bool
    {
        return $this->availabilityRepository->hasOverlappingAvailability($doctorId, $startsAt, $endsAt);
    }

    public function isWithinAvailabilityWindow(int $availabilityId, string $startTime, string $endTime): bool
    {
        return $this->availabilityRepository->isWithinAvailabilityWindow($availabilityId, $startTime, $endTime);
    }

    public function isValidSlotTime(int $availabilityId, string $startTime, string $endTime): bool
    {
        return $this->availabilityRepository->isValidSlotTime($availabilityId, $startTime, $endTime);
    }
}
