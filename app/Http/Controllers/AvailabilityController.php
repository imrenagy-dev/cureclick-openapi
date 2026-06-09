<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseHelper;
use App\Http\Resources\AvailabilityResource;
use App\Models\Availability;
use App\Http\Requests\StoreAvailabilityRequest;
use App\Services\AvailabilityServiceInterface;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class AvailabilityController extends ApiController
{
    public function __construct(private readonly AvailabilityServiceInterface $availabilityService)
    {
    }

    #[OA\Get(
        path: '/availability',
        operationId: 'availability.index',
        summary: 'List all availabilities',
        tags: ['Availability'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Availabilities list',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Availabilities list'),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Availability')),
                    ]
                )
            ),
        ]
    )]
    public function index(): JsonResponse
    {
        return JsonResponseHelper::success(
            AvailabilityResource::collection($this->availabilityService->getAvailabilities()),
            'Availabilities list'
        );
    }

    #[OA\Post(
        path: '/availability',
        operationId: 'availability.store',
        summary: 'Create an availability window for a doctor',
        tags: ['Availability'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['doctor_id', 'starts_at', 'ends_at', 'slot'],
                properties: [
                    new OA\Property(property: 'doctor_id', type: 'integer', example: 1),
                    new OA\Property(
                        property: 'starts_at',
                        type: 'string',
                        format: 'date-time',
                        example: '2026-07-01 08:00:00'
                    ),
                    new OA\Property(
                        property: 'ends_at',
                        type: 'string',
                        format: 'date-time',
                        example: '2026-07-01 17:00:00'
                    ),
                    new OA\Property(
                        property: 'slot',
                        type: 'integer',
                        example: 30,
                        description: 'Slot duration in minutes (min: 30)'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Availability created',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Availability created'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Availability'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreAvailabilityRequest $request): JsonResponse
    {
        $availability = new Availability();
        $availability = $this->availabilityService->createAvailabilityByRequest($request, $availability);
        return JsonResponseHelper::created(new AvailabilityResource($availability), 'Availability created');
    }

    #[OA\Get(
        path: '/availability/{id}',
        operationId: 'availability.show',
        summary: 'Show an availability',
        tags: ['Availability'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Availability details',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Availability details'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Availability'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Availability not found'),
        ]
    )]
    public function show(Availability $availability): JsonResponse
    {
        return JsonResponseHelper::success(new AvailabilityResource($availability), 'Availability details');
    }
}
