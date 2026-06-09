<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseHelper;
use App\Http\Resources\DoctorResources;
use App\Models\Doctor;
use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Services\DoctorServiceInterface;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class DoctorController extends ApiController
{
    public function __construct(private readonly DoctorServiceInterface $doctorService)
    {
    }

    #[OA\Get(
        path: '/doctor',
        operationId: 'doctor.index',
        summary: 'List all doctors',
        tags: ['Doctor'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Doctors list',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Doctors list'),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Doctor')),
                    ]
                )
            ),
        ]
    )]
    public function index(): JsonResponse
    {
        return JsonResponseHelper::success(
            DoctorResources::collection($this->doctorService->getDoctors()),
            'Doctors list'
        );
    }

    #[OA\Post(
        path: '/doctor',
        operationId: 'doctor.store',
        summary: 'Create a doctor',
        tags: ['Doctor'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'speciality'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Dr. Gregory House'),
                    new OA\Property(property: 'email', type: 'string', example: 'gregory.house@example.com'),
                    new OA\Property(property: 'speciality', type: 'string', example: 'Diagnostic'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Doctor created',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Doctor created'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Doctor'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreDoctorRequest $request): JsonResponse
    {
        $doctor = new Doctor();
        $doctor = $this->doctorService->createDoctorByRequest($request, $doctor);
        return JsonResponseHelper::created(new DoctorResources($doctor), 'Doctor created');
    }

    #[OA\Get(
        path: '/doctor/{id}',
        operationId: 'doctor.show',
        summary: 'Show a doctor',
        tags: ['Doctor'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Doctor details',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Doctor details'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Doctor'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Doctor not found'),
        ]
    )]
    public function show(Doctor $doctor): JsonResponse
    {
        return JsonResponseHelper::success(new DoctorResources($doctor), 'Doctor details');
    }

    #[OA\Put(
        path: '/doctor/{id}',
        operationId: 'doctor.update',
        summary: 'Update a doctor',
        tags: ['Doctor'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string'),
                    new OA\Property(property: 'email', type: 'string'),
                    new OA\Property(property: 'speciality', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Doctor is updated',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Doctor is updated'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Doctor'),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Doctor is not changed'),
            new OA\Response(response: 404, description: 'Doctor not found'),
        ]
    )]
    public function update(UpdateDoctorRequest $request, Doctor $doctor): JsonResponse
    {
        $doctorRefresh = $this->doctorService->saveDoctorByRequest($request, $doctor);
        if ($doctorRefresh instanceof Doctor) {
            return JsonResponseHelper::updated(new DoctorResources($doctor), 'Doctor is updated');
        }

        return JsonResponseHelper::error(new DoctorResources($doctor), 'Doctor is not changed');
    }

    #[OA\Delete(
        path: '/doctor/{id}',
        operationId: 'doctor.destroy',
        summary: 'Delete a doctor',
        tags: ['Doctor'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Doctor deleted'),
            new OA\Response(response: 400, description: 'Doctor is not changed'),
            new OA\Response(response: 404, description: 'Doctor not found'),
        ]
    )]
    public function destroy(Doctor $doctor): JsonResponse
    {
        if ($this->doctorService->deleteDoctor($doctor) === true) {
            return JsonResponseHelper::deleted([], 'Doctor deleted');
        }

        return JsonResponseHelper::error(new DoctorResources($doctor), 'Doctor is not changed');
    }
}
