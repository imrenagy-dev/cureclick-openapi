<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientAppointmentController;
use App\Http\Controllers\SlotController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::apiResource('doctor', DoctorController::class);
Route::apiResource('patient', PatientController::class);
Route::apiResource('availability', AvailabilityController::class)->only(['index', 'show', 'store']);
Route::apiResource('appointment', AppointmentController::class);
Route::get('slots', [SlotController::class, 'index']);
Route::get('patient/{patient}/appointments', [PatientAppointmentController::class, 'index']);
