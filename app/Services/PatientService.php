<?php

namespace App\Services;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use App\Repositories\PatientRepositoryInterface;
use Illuminate\Support\Collection;

class PatientService implements PatientServiceInterface
{
    public function __construct(private readonly PatientRepositoryInterface $patientRepository)
    {
    }

    public function getPatients(): Collection
    {
        return $this->patientRepository->getPatients();
    }

    public function getPatientById(int $patientId): Patient|null
    {
        return $this->patientRepository->getPatientById($patientId);
    }

    public function savePatient(Patient $patient): bool
    {
        return $this->patientRepository->savePatient($patient);
    }

    public function deletePatient(Patient $patient): bool
    {
        return $this->patientRepository->deletePatient($patient);
    }

    public function savePatientByRequest(UpdatePatientRequest $request, Patient $patient): Patient|null
    {
        if ($this->patientRepository->savePatientByRequest($request, $patient)) {
            return $this->getPatientByRefresh($patient);
        }
        return null;
    }

    public function createPatientByRequest(StorePatientRequest $request, Patient $patient): Patient
    {
        return $this->patientRepository->createPatientByRequest($request, $patient);
    }

    public function getPatientByRefresh(Patient $patient): Patient
    {
        return $patient->refresh();
    }
}
