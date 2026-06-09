<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::all();

        Availability::all()->each(function (Availability $availability) use ($patients) {
            $windowEnd = new \DateTimeImmutable($availability->ends_at);
            $slotStart = new \DateTimeImmutable($availability->starts_at);
            $interval = new \DateInterval("PT{$availability->slot}M");
            $slotEnd = $slotStart->add($interval);

            if ($slotEnd > $windowEnd) {
                return;
            }

            $status = fake()->randomElement(['pending', 'confirmed', 'completed', 'cancelled']);

            Appointment::factory()->create([
                'doctor_id' => $availability->doctor_id,
                'patient_id' => $patients->random()->id,
                'availability_id' => $availability->id,
                'start_time' => $slotStart->format('Y-m-d H:i:s'),
                'end_time' => $slotEnd->format('Y-m-d H:i:s'),
                'status' => $status,
                'cancel_reason' => $status === 'cancelled' ? fake('en_US')->sentence() : null,
            ]);
        });
    }
}
