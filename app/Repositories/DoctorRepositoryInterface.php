<?php

namespace App\Repositories;

use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Doctor;
use Illuminate\Support\Collection;

interface DoctorRepositoryInterface
{
    public function getDoctors(): Collection;

    public function getDoctorById(int $doctorId): Doctor|null;

    public function saveDoctor(Doctor $doctor): bool;

    public function deleteDoctor(Doctor $doctor): bool;

    public function saveDoctorByRequest(UpdateDoctorRequest $request, Doctor $doctor): bool;

    public function createDoctorByRequest(StoreDoctorRequest $request, Doctor $doctor): Doctor;
}
