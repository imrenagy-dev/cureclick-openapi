<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * @property int $id
 * @property int $doctor_id
 * @property int $patient_id
 * @property int $availability_id
 * @property string $start_time
 * @property string $end_time
 * @property string $status
 * @property string $cancel_reason
 */
#[OA\Schema(
    schema: 'Appointment',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'doctor_id', type: 'integer', example: 1),
        new OA\Property(property: 'patient_id', type: 'integer', example: 1),
        new OA\Property(property: 'availability_id', type: 'integer', example: 1),
        new OA\Property(property: 'start_time', type: 'string', format: 'date-time', example: '2026-07-01 09:00:00'),
        new OA\Property(property: 'end_time', type: 'string', format: 'date-time', example: '2026-07-01 09:30:00'),
        new OA\Property(property: 'status', type: 'string', enum: ['pending', 'confirmed', 'completed', 'cancelled'], example: 'pending'),
        new OA\Property(property: 'cancel_reason', type: 'string', nullable: true, example: null),
    ]
)]
class AppointmentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'doctor_id' => $this->doctor_id,
            'patient_id' => $this->patient_id,
            'availability_id' => $this->availability_id,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'status' => $this->status,
            'cancel_reason' => $this->cancel_reason,
        ];
    }
}
