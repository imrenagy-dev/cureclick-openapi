<?php

namespace App\Repositories;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Support\Collection;

interface PatientRepositoryInterface
{
    public function getPatients(): Collection;

    public function getPatientById(int $patientId): Patient|null;

    public function savePatient(Patient $patient): bool;

    public function deletePatient(Patient $patient): bool;

    public function savePatientByRequest(UpdatePatientRequest $request, Patient $patient): bool;

    public function createPatientByRequest(StorePatientRequest $request, Patient $patient): Patient;
}
