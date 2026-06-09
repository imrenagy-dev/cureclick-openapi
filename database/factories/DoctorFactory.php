<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Dr. ' . fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'speciality' => fake()->randomElement([
                'Cardiology',
                'Neurology',
                'Orthopedics',
                'Oncology',
            ]),
        ];
    }
}
