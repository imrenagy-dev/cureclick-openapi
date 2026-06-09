<?php

namespace App\Helpers;

use App\Models\Doctor;
use Illuminate\Http\JsonResponse;

class JsonResponseHelper
{
    public static function defaultResponse(
        mixed $data,
        string $message,
        int $status,
        bool $success,
        array $meta = [],
        array $headers = []
    ): JsonResponse
    {
        $jsonData = [
            "success" => $success,
            "message" => $message,
            "data" => $data
        ];

        if (!empty($meta)) {
            $jsonData['meta'] = $meta;
        }

        return response()->json($jsonData, $status, $headers);
    }

    /**
     * status 200
     */
    public static function success(mixed $data, string $message, array $meta = []): JsonResponse
    {
        return self::defaultResponse($data, $message, 200, true, $meta);
    }

    /**
     * status 201
     */
    public static function created(mixed $data, string $message, array $meta = []): JsonResponse
    {
        return self::defaultResponse($data, $message, 201, true, $meta);
    }

    /**
     * status 200
     */
    public static function updated(mixed $data, string $message, array $meta = []): JsonResponse
    {
        return self::defaultResponse($data, $message, 200, true, $meta);
    }

    /**
     * status 204
     */
    public static function deleted(mixed $data, string $message, array $meta = []): JsonResponse
    {
        return self::defaultResponse($data, $message, 204, true, $meta);
    }

    /**
     * status 400
     */
    public static function error(mixed $data, string $message, array $meta = []): JsonResponse
    {
        return self::defaultResponse($data, $message, 400, false, $meta);
    }

}
