<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseHelper;
use App\Http\Requests\ListPatientAppointmentsRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Patient;
use App\Services\AppointmentServiceInterface;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class PatientAppointmentController extends ApiController
{
    public function __construct(private readonly AppointmentServiceInterface $appointmentService)
    {
    }

    #[OA\Get(
        path: '/patient/{id}/appointments',
        operationId: 'patient.appointments',
        summary: "List a patient's appointments",
        tags: ['Patient'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(
                name: 'status',
                in: 'query',
                required: false,
                schema: new OA\Schema(
                    type: 'string',
                    enum: ['pending', 'confirmed', 'completed', 'cancelled']
                )
            ),
            new OA\Parameter(name: 'date_from', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date-time')),
            new OA\Parameter(name: 'date_to', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date-time')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Patient appointments list',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Patient appointments list'),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Appointment')),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Patient not found'),
        ]
    )]
    public function index(ListPatientAppointmentsRequest $request, Patient $patient): JsonResponse
    {
        return JsonResponseHelper::success(
            AppointmentResource::collection($this->appointmentService->getPatientAppointments($patient, $request)),
            'Patient appointments list'
        );
    }
}
