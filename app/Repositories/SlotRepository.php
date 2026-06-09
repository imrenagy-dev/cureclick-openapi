<?php

namespace App\Repositories;

use App\Http\Requests\ListSlotsRequest;
use App\Models\Availability;
use Illuminate\Support\Collection;

class SlotRepository implements SlotRepositoryInterface
{
    public function getAvailabilitiesWithAppointments(ListSlotsRequest $request): Collection
    {
        $query = Availability::with([
            'doctor',
            'appointments' => function ($q) {
                $q->whereNotIn('status', ['cancelled']);
            },
        ])->where('ends_at', '>', now());

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->integer('doctor_id'));
        }

        if ($request->filled('speciality')) {
            $query->whereHas('doctor', function ($q) use ($request) {
                $q->where('speciality', $request->input('speciality'));
            });
        }

        if ($request->filled('date_from')) {
            $query->where('ends_at', '>', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->where('starts_at', '<', $request->input('date_to'));
        }

        return $query->get();
    }
}
