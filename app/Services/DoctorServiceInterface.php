<?php

namespace App\Services;

use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Doctor;
use Illuminate\Support\Collection;

interface DoctorServiceInterface
{
    public function getDoctors(): Collection;

    public function getDoctorById(int $doctorId): Doctor|null;

    public function saveDoctor(Doctor $doctor): bool;

    public function deleteDoctor(Doctor $doctor): bool;

    public function saveDoctorByRequest(UpdateDoctorRequest $request, Doctor $doctor): Doctor|null;

    public function createDoctorByRequest(StoreDoctorRequest $request, Doctor $doctor): Doctor;

    public function getDoctorByRefresh(Doctor $doctor): Doctor;
}
