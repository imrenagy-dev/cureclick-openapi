<?php

namespace App\Providers;

use App\Repositories\AppointmentRepository;
use App\Repositories\AppointmentRepositoryInterface;
use App\Repositories\SlotRepository;
use App\Repositories\SlotRepositoryInterface;
use App\Services\SlotService;
use App\Services\SlotServiceInterface;
use App\Repositories\AvailabilityRepository;
use App\Repositories\AvailabilityRepositoryInterface;
use App\Repositories\DoctorRepository;
use App\Repositories\DoctorRepositoryInterface;
use App\Repositories\PatientRepository;
use App\Repositories\PatientRepositoryInterface;
use App\Services\AppointmentService;
use App\Services\AppointmentServiceInterface;
use App\Services\AvailabilityService;
use App\Services\AvailabilityServiceInterface;
use App\Services\DoctorService;
use App\Services\DoctorServiceInterface;
use App\Services\PatientService;
use App\Services\PatientServiceInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(DoctorRepositoryInterface::class, DoctorRepository::class);
        $this->app->bind(DoctorServiceInterface::class, DoctorService::class);
        $this->app->bind(PatientRepositoryInterface::class, PatientRepository::class);
        $this->app->bind(PatientServiceInterface::class, PatientService::class);
        $this->app->bind(AvailabilityRepositoryInterface::class, AvailabilityRepository::class);
        $this->app->bind(AvailabilityServiceInterface::class, AvailabilityService::class);
        $this->app->bind(AppointmentRepositoryInterface::class, AppointmentRepository::class);
        $this->app->bind(AppointmentServiceInterface::class, AppointmentService::class);
        $this->app->bind(SlotRepositoryInterface::class, SlotRepository::class);
        $this->app->bind(SlotServiceInterface::class, SlotService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
