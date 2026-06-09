<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseHelper;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Services\AppointmentServiceInterface;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class AppointmentController extends ApiController
{
    public function __construct(private readonly AppointmentServiceInterface $appointmentService)
    {
    }

    #[OA\Get(
        path: '/appointment',
        operationId: 'appointment.index',
        summary: 'List all appointments',
        tags: ['Appointment'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointments list',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Appointments list'),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Appointment')),
                    ]
                )
            ),
        ]
    )]
    public function index(): JsonResponse
    {
        return JsonResponseHelper::success(
            AppointmentResource::collection($this->appointmentService->getAppointments()),
            'Appointments list'
        );
    }

    #[OA\Post(
        path: '/appointment',
        operationId: 'appointment.store',
        summary: 'Book an appointment',
        tags: ['Appointment'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['doctor_id', 'patient_id', 'availability_id', 'start_time', 'end_time'],
                properties: [
                    new OA\Property(property: 'doctor_id', type: 'integer', example: 1),
                    new OA\Property(property: 'patient_id', type: 'integer', example: 1),
                    new OA\Property(property: 'availability_id', type: 'integer', example: 1),
                    new OA\Property(
                        property: 'start_time',
                        type: 'string',
                        format: 'date-time',
                        example: '2026-07-01 09:00:00'
                    ),
                    new OA\Property(
                        property: 'end_time',
                        type: 'string',
                        format: 'date-time',
                        example: '2026-07-01 09:30:00'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Appointment created — status is always set to pending',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Appointment created'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Appointment'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $appointment = new Appointment();
        $appointment = $this->appointmentService->createAppointmentByRequest($request, $appointment);
        return JsonResponseHelper::created(new AppointmentResource($appointment), 'Appointment created');
    }

    #[OA\Get(
        path: '/appointment/{id}',
        operationId: 'appointment.show',
        summary: 'Show an appointment',
        tags: ['Appointment'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment details',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Appointment details'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Appointment'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Appointment not found'),
        ]
    )]
    public function show(Appointment $appointment): JsonResponse
    {
        return JsonResponseHelper::success(new AppointmentResource($appointment), 'Appointment details');
    }

    #[OA\Put(
        path: '/appointment/{id}',
        operationId: 'appointment.update',
        summary: 'Update appointment status',
        tags: ['Appointment'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'status',
                        type: 'string',
                        enum: ['pending', 'confirmed', 'completed', 'cancelled'],
                        description: 'Allowed transitions: pending→confirmed, pending→cancelled, '
                            . 'confirmed→completed, confirmed→cancelled (only if >24h away)'
                    ),
                    new OA\Property(
                        property: 'cancel_reason',
                        type: 'string',
                        description: 'Required when status is cancelled',
                        example: 'Patient requested cancellation.'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment is updated',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Appointment is updated'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Appointment'),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Appointment is not changed'),
            new OA\Response(response: 404, description: 'Appointment not found'),
            new OA\Response(response: 422, description: 'Invalid status transition'),
        ]
    )]
    public function update(UpdateAppointmentRequest $request, Appointment $appointment): JsonResponse
    {
        $refreshed = $this->appointmentService->saveAppointmentByRequest($request, $appointment);
        if ($refreshed instanceof Appointment) {
            return JsonResponseHelper::updated(new AppointmentResource($refreshed), 'Appointment is updated');
        }

        return JsonResponseHelper::error(new AppointmentResource($appointment), 'Appointment is not changed');
    }

    #[OA\Delete(
        path: '/appointment/{id}',
        operationId: 'appointment.destroy',
        summary: 'Delete an appointment',
        tags: ['Appointment'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Appointment deleted'),
            new OA\Response(response: 400, description: 'Appointment is not changed'),
            new OA\Response(response: 404, description: 'Appointment not found'),
        ]
    )]
    public function destroy(Appointment $appointment): JsonResponse
    {
        if ($this->appointmentService->deleteAppointment($appointment) === true) {
            return JsonResponseHelper::deleted([], 'Appointment deleted');
        }

        return JsonResponseHelper::error(new AppointmentResource($appointment), 'Appointment is not changed');
    }
}
