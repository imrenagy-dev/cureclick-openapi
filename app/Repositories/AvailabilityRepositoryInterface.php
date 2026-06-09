<?php

namespace App\Repositories;

use App\Http\Requests\StoreAvailabilityRequest;
use App\Models\Availability;
use Illuminate\Support\Collection;

interface AvailabilityRepositoryInterface
{
    public function getAvailabilities(): Collection;

    public function createAvailabilityByRequest(StoreAvailabilityRequest $request, Availability $availability): Availability;

    public function hasOverlappingAvailability(int $doctorId, string $startsAt, string $endsAt): bool;

    public function isWithinAvailabilityWindow(int $availabilityId, string $startTime, string $endTime): bool;

    public function isValidSlotTime(int $availabilityId, string $startTime, string $endTime): bool;
}
