<?php

namespace App\Services;

use App\Http\Requests\ListPatientAppointmentsRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Patient;
use App\Repositories\AppointmentRepositoryInterface;
use Illuminate\Support\Collection;

class AppointmentService implements AppointmentServiceInterface
{
    public function __construct(private readonly AppointmentRepositoryInterface $appointmentRepository)
    {
    }

    public function getAppointments(): Collection
    {
        return $this->appointmentRepository->getAppointments();
    }

    public function getAppointmentById(int $appointmentId): Appointment|null
    {
        return $this->appointmentRepository->getAppointmentById($appointmentId);
    }

    public function saveAppointment(Appointment $appointment): bool
    {
        return $this->appointmentRepository->saveAppointment($appointment);
    }

    public function deleteAppointment(Appointment $appointment): bool
    {
        return $this->appointmentRepository->deleteAppointment($appointment);
    }

    public function saveAppointmentByRequest(UpdateAppointmentRequest $request, Appointment $appointment): Appointment|null
    {
        if ($this->appointmentRepository->saveAppointmentByRequest($request, $appointment)) {
            return $this->getAppointmentByRefresh($appointment);
        }
        return null;
    }

    public function createAppointmentByRequest(StoreAppointmentRequest $request, Appointment $appointment): Appointment
    {
        return $this->appointmentRepository->createAppointmentByRequest($request, $appointment);
    }

    public function getAppointmentByRefresh(Appointment $appointment): Appointment
    {
        return $appointment->refresh();
    }

    public function isFreeAppointmentSlot(int $availabilityId, string $startTime, string $endTime): bool
    {
        return $this->appointmentRepository->isFreeAppointmentSlot($availabilityId, $startTime, $endTime);
    }

    public function hasPatientAppointInThisWindow(int $patientId, string $startTime, string $endTime): bool
    {
        return $this->appointmentRepository->hasPatientAppointInThisWindow($patientId, $startTime, $endTime);
    }

    public function getPatientAppointments(Patient $patient, ListPatientAppointmentsRequest $request): Collection
    {
        return $this->appointmentRepository->getPatientAppointments($patient, $request);
    }
}
