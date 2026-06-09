<?php

namespace App\Repositories;

use App\Http\Requests\ListPatientAppointmentsRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Support\Collection;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    public function getAppointments(): Collection
    {
        return Appointment::all();
    }

    public function getAppointmentById(int $appointmentId): Appointment|null
    {
        return Appointment::find($appointmentId);
    }

    public function saveAppointment(Appointment $appointment): bool
    {
        return $appointment->save();
    }

    public function deleteAppointment(Appointment $appointment): bool
    {
        return $appointment->delete();
    }

    public function saveAppointmentByRequest(UpdateAppointmentRequest $request, Appointment $appointment): bool
    {
        return $appointment->fill($request->validated())->save();
    }

    public function createAppointmentByRequest(StoreAppointmentRequest $request, Appointment $appointment): Appointment
    {
        return $appointment->create(array_merge($request->validated(), ['status' => 'pending']));
    }

    public function isFreeAppointmentSlot(int $availabilityId, string $startTime, string $endTime): bool
    {
        return !Appointment::where('availability_id', $availabilityId)
            ->whereNotIn('status', ['cancelled'])
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();
    }

    public function hasPatientAppointInThisWindow(int $patientId, string $startTime, string $endTime): bool
    {
        return Appointment::where('patient_id', $patientId)
            ->whereNotIn('status', ['cancelled'])
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();
    }

    public function getPatientAppointments(Patient $patient, ListPatientAppointmentsRequest $request): Collection
    {
        $query = $patient->appointments()->getQuery();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('date_from')) {
            $query->where('start_time', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->where('start_time', '<=', $request->input('date_to'));
        }

        return $query->get();
    }
}
