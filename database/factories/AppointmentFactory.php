<?php

namespace Database\Factories;

use App\Models\Availability;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        $startTime = fake()->dateTimeBetween('+1 day', '+30 days');
        $endTime = (new \DateTimeImmutable($startTime->format('Y-m-d H:i:s')))->modify('+30 minutes');
        $status = fake()->randomElement(['pending', 'confirmed', 'completed', 'cancelled']);

        return [
            'doctor_id' => Doctor::factory(),
            'patient_id' => Patient::factory(),
            'availability_id' => Availability::factory(),
            'start_time' => $startTime->format('Y-m-d H:i:s'),
            'end_time' => $endTime->format('Y-m-d H:i:s'),
            'status' => $status,
            'cancel_reason' => $status === 'cancelled' ? fake()->sentence() : null,
        ];
    }
}
