<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Slot',
    properties: [
        new OA\Property(property: 'doctor_id', type: 'integer', example: 1),
        new OA\Property(property: 'doctor_name', type: 'string', example: 'Dr. Gregory House'),
        new OA\Property(property: 'speciality', type: 'string', example: 'Diagnostic'),
        new OA\Property(property: 'availability_id', type: 'integer', example: 1),
        new OA\Property(property: 'start_time', type: 'string', format: 'date-time', example: '2026-07-01 09:00:00'),
        new OA\Property(property: 'end_time', type: 'string', format: 'date-time', example: '2026-07-01 09:30:00'),
    ]
)]
class SlotResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'doctor_id' => $this->resource['doctor_id'],
            'doctor_name' => $this->resource['doctor_name'],
            'speciality' => $this->resource['speciality'],
            'availability_id' => $this->resource['availability_id'],
            'start_time' => $this->resource['start_time'],
            'end_time' => $this->resource['end_time'],
        ];
    }
}
