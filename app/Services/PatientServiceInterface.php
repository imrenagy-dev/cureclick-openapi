<?php

namespace App\Services;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Support\Collection;

interface PatientServiceInterface
{
    public function getPatients(): Collection;

    public function getPatientById(int $patientId): Patient|null;

    public function savePatient(Patient $patient): bool;

    public function deletePatient(Patient $patient): bool;

    public function savePatientByRequest(UpdatePatientRequest $request, Patient $patient): Patient|null;

    public function createPatientByRequest(StorePatientRequest $request, Patient $patient): Patient;

    public function getPatientByRefresh(Patient $patient): Patient;
}
