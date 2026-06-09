<?php

namespace App\Services;

use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Doctor;
use App\Repositories\DoctorRepositoryInterface;
use Illuminate\Support\Collection;

class DoctorService implements DoctorServiceInterface
{
    public function __construct(private readonly DoctorRepositoryInterface $doctorRepository)
    {
    }

    public function getDoctors(): Collection
    {
        return $this->doctorRepository->getDoctors();
    }

    public function getDoctorById(int $doctorId): Doctor|null
    {
        return $this->doctorRepository->getDoctorById($doctorId);
    }

    public function saveDoctor(Doctor $doctor): bool
    {
        return $this->doctorRepository->saveDoctor($doctor);
    }

    public function deleteDoctor(Doctor $doctor): bool
    {
        return $this->doctorRepository->deleteDoctor($doctor);
    }

    public function saveDoctorByRequest(UpdateDoctorRequest $request, Doctor $doctor): Doctor|null
    {
        if ($this->doctorRepository->saveDoctorByRequest($request, $doctor)) {
            return $this->getDoctorByRefresh($doctor);
        }
        return null;
    }

    public function createDoctorByRequest(StoreDoctorRequest $request, Doctor $doctor): Doctor
    {
        return $this->doctorRepository->createDoctorByRequest($request, $doctor);
    }

    public function getDoctorByRefresh(Doctor $doctor): Doctor
    {
        return $doctor->refresh();
    }
}
