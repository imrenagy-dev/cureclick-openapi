<?php

namespace App\Repositories;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Support\Collection;

class PatientRepository implements PatientRepositoryInterface
{
    public function getPatients(): Collection
    {
        return Patient::all();
    }

    public function getPatientById(int $patientId): Patient|null
    {
        return Patient::find($patientId);
    }

    public function savePatient(Patient $patient): bool
    {
        return $patient->save();
    }

    public function deletePatient(Patient $patient): bool
    {
        return $patient->delete();
    }

    public function savePatientByRequest(UpdatePatientRequest $request, Patient $patient): bool
    {
        return $patient->fill($request->validated())->save();
    }

    public function createPatientByRequest(StorePatientRequest $request, Patient $patient): Patient
    {
        return $patient->create($request->validated());
    }
}
