<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(title: 'CureClick API', version: '0.1.0', description: 'Patient Appointment Booking API')]
#[OA\Server(url: '/api', description: 'API Server')]
abstract class ApiController
{
    //
}
