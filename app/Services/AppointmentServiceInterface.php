<?php

namespace App\Services;

use App\Http\Requests\ListPatientAppointmentsRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Support\Collection;

interface AppointmentServiceInterface
{
    public function getAppointments(): Collection;

    public function getAppointmentById(int $appointmentId): Appointment|null;

    public function saveAppointment(Appointment $appointment): bool;

    public function deleteAppointment(Appointment $appointment): bool;

    public function saveAppointmentByRequest(UpdateAppointmentRequest $request, Appointment $appointment): Appointment|null;

    public function createAppointmentByRequest(StoreAppointmentRequest $request, Appointment $appointment): Appointment;

    public function getAppointmentByRefresh(Appointment $appointment): Appointment;

    public function isFreeAppointmentSlot(int $availabilityId, string $startTime, string $endTime): bool;

    public function hasPatientAppointInThisWindow(int $patientId, string $startTime, string $endTime): bool;

    public function getPatientAppointments(Patient $patient, ListPatientAppointmentsRequest $request): Collection;
}
