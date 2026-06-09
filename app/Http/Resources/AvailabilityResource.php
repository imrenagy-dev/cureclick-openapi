<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * @property int $id
 * @property int $doctor_id
 * @property string $starts_at
 * @property string $ends_at
 * @property string $slot
 */
#[OA\Schema(
    schema: 'Availability',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'doctor_id', type: 'integer', example: 1),
        new OA\Property(property: 'starts_at', type: 'string', format: 'date-time', example: '2026-07-01 08:00:00'),
        new OA\Property(property: 'ends_at', type: 'string', format: 'date-time', example: '2026-07-01 17:00:00'),
        new OA\Property(property: 'slot', type: 'integer', example: 30),
    ]
)]
class AvailabilityResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'doctor_id' => $this->doctor_id,
            'starts_at' => $this->starts_at,
            'ends_at' => $this->ends_at,
            'slot' => $this->slot,
        ];
    }
}
