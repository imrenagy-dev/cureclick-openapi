<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseHelper;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Services\PatientServiceInterface;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class PatientController extends ApiController
{
    public function __construct(private readonly PatientServiceInterface $patientService)
    {
    }

    #[OA\Get(
        path: '/patient',
        operationId: 'patient.index',
        summary: 'List all patients',
        tags: ['Patient'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Patients list',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Patients list'),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Patient')),
                    ]
                )
            ),
        ]
    )]
    public function index(): JsonResponse
    {
        return JsonResponseHelper::success(
            PatientResource::collection($this->patientService->getPatients()),
            'Patients list'
        );
    }

    #[OA\Post(
        path: '/patient',
        operationId: 'patient.store',
        summary: 'Create a patient',
        tags: ['Patient'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'phone_number'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                    new OA\Property(property: 'email', type: 'string', example: 'john.doe@example.com'),
                    new OA\Property(property: 'phone_number', type: 'string', example: '+1234567890'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Patient created',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Patient created'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Patient'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StorePatientRequest $request): JsonResponse
    {
        $patient = new Patient();
        $patient = $this->patientService->createPatientByRequest($request, $patient);
        return JsonResponseHelper::created(new PatientResource($patient), 'Patient created');
    }

    #[OA\Get(
        path: '/patient/{id}',
        operationId: 'patient.show',
        summary: 'Show a patient',
        tags: ['Patient'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Patient details',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Patient details'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Patient'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Patient not found'),
        ]
    )]
    public function show(Patient $patient): JsonResponse
    {
        return JsonResponseHelper::success(new PatientResource($patient), 'Patient details');
    }

    #[OA\Put(
        path: '/patient/{id}',
        operationId: 'patient.update',
        summary: 'Update a patient',
        tags: ['Patient'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string'),
                    new OA\Property(property: 'email', type: 'string'),
                    new OA\Property(property: 'phone_number', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Patient is updated',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Patient is updated'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Patient'),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Patient is not changed'),
            new OA\Response(response: 404, description: 'Patient not found'),
        ]
    )]
    public function update(UpdatePatientRequest $request, Patient $patient): JsonResponse
    {
        $patientRefresh = $this->patientService->savePatientByRequest($request, $patient);
        if ($patientRefresh instanceof Patient) {
            return JsonResponseHelper::updated(new PatientResource($patientRefresh), 'Patient is updated');
        }

        return JsonResponseHelper::error(new PatientResource($patient), 'Patient is not changed');
    }

    #[OA\Delete(
        path: '/patient/{id}',
        operationId: 'patient.destroy',
        summary: 'Delete a patient',
        tags: ['Patient'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Patient deleted'),
            new OA\Response(response: 400, description: 'Patient is not changed'),
            new OA\Response(response: 404, description: 'Patient not found'),
        ]
    )]
    public function destroy(Patient $patient): JsonResponse
    {
        if ($this->patientService->deletePatient($patient) === true) {
            return JsonResponseHelper::deleted([], 'Patient deleted');
        }

        return JsonResponseHelper::error(new PatientResource($patient), 'Patient is not changed');
    }
}
