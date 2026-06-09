<?php

namespace Database\Factories;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class AvailabilityFactory extends Factory
{
    public function definition(): array
    {
        $slot = fake()->randomElement([30, 45, 60]);
        $date = fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d');
        $startHour = fake()->randomElement([8, 9, 10, 13, 14]);
        $hoursOpen = fake()->randomElement([4, 6, 8]);

        $startsAt = new \DateTimeImmutable("{$date} {$startHour}:00:00");
        $endsAt = $startsAt->modify("+{$hoursOpen} hours");

        return [
            'doctor_id' => Doctor::factory(),
            'starts_at' => $startsAt->format('Y-m-d H:i:s'),
            'ends_at' => $endsAt->format('Y-m-d H:i:s'),
            'slot' => $slot,
        ];
    }
}
