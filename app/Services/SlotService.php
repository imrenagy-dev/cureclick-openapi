<?php

namespace App\Services;

use App\Http\Requests\ListSlotsRequest;
use App\Models\Availability;
use App\Repositories\SlotRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class SlotService implements SlotServiceInterface
{
    public function __construct(private readonly SlotRepositoryInterface $slotRepository)
    {
    }

    public function getFreeSlots(ListSlotsRequest $request): LengthAwarePaginator
    {
        $free = [];
        foreach ($this->slotRepository->getAvailabilitiesWithAppointments($request) as $availability) {
            array_push($free, ...$this->getSlotsForAvailability($availability));
        }
        return $this->paginate($free, $request);
    }

    private function getSlotsForAvailability(Availability $availability): array
    {
        $slots = [];
        $slotStart = new \DateTimeImmutable($availability->starts_at);
        $windowEnd = new \DateTimeImmutable($availability->ends_at);
        $interval = new \DateInterval("PT{$availability->slot}M");

        while (($slotEnd = $slotStart->add($interval)) <= $windowEnd) {
            $startStr = $slotStart->format('Y-m-d H:i:s');
            $endStr = $slotEnd->format('Y-m-d H:i:s');

            if (!$this->isBooked($availability->appointments, $startStr, $endStr)) {
                $slots[] = [
                    'doctor_id' => $availability->doctor_id,
                    'doctor_name' => $availability->doctor->name,
                    'speciality' => $availability->doctor->speciality,
                    'availability_id' => $availability->id,
                    'start_time' => $startStr,
                    'end_time' => $endStr,
                ];
            }

            $slotStart = $slotEnd;
        }

        return $slots;
    }

    private function paginate(array $items, ListSlotsRequest $request): LengthAwarePaginator
    {
        $perPage = $request->integer('per_page', 15);
        $page = $request->integer('page', 1);
        $pageItems = array_slice($items, ($page - 1) * $perPage, $perPage);

        return new LengthAwarePaginator($pageItems, count($items), $perPage, $page, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'query' => $request->query(),
        ]);
    }

    private function isBooked(Collection $appointments, string $startStr, string $endStr): bool
    {
        foreach ($appointments as $apt) {
            if ($apt->start_time < $endStr && $apt->end_time > $startStr) {
                return true;
            }
        }
        return false;
    }
}
