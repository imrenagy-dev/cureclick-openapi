<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $speciality
 */
#[OA\Schema(
    schema: 'Doctor',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Dr. Gregory House'),
        new OA\Property(property: 'email', type: 'string', example: 'gregory.house@example.com'),
        new OA\Property(property: 'speciality', type: 'string', example: 'Diagnostic'),
    ]
)]
class DoctorResources extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'speciality' => $this->speciality
        ];
    }

}
