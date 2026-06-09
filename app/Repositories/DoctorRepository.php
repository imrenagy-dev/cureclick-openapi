<?php

namespace App\Repositories;

use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Doctor;
use Illuminate\Support\Collection;

class DoctorRepository implements DoctorRepositoryInterface
{

    public function getDoctors(): Collection
    {
        return Doctor::all();
    }

    public function getDoctorById(int $doctorId): Doctor|null
    {
        return Doctor::find($doctorId);
    }

    public function saveDoctor(Doctor $doctor): bool
    {
        return $doctor->save();
    }

    public function deleteDoctor(Doctor $doctor): bool
    {
        return $doctor->delete();
    }

    public function saveDoctorByRequest(UpdateDoctorRequest $request, Doctor $doctor): bool
    {
        return $doctor->fill($request->validated())->save();
    }

    public function createDoctorByRequest(StoreDoctorRequest $request, Doctor $doctor): Doctor
    {
        return $doctor->create($request->validated());
    }
}
