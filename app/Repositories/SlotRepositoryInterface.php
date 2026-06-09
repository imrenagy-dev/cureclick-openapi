<?php

namespace App\Repositories;

use App\Http\Requests\ListSlotsRequest;
use Illuminate\Support\Collection;

interface SlotRepositoryInterface
{
    public function getAvailabilitiesWithAppointments(ListSlotsRequest $request): Collection;
}
