<?php

namespace App\Services;

use App\Http\Requests\ListSlotsRequest;
use Illuminate\Pagination\LengthAwarePaginator;

interface SlotServiceInterface
{
    public function getFreeSlots(ListSlotsRequest $request): LengthAwarePaginator;
}
