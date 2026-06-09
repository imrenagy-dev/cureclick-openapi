<?php

namespace Database\Seeders;

use App\Models\Availability;
use App\Models\Doctor;
use Illuminate\Database\Seeder;

class AvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        Doctor::all()->each(function (Doctor $doctor) {
            Availability::factory(3)->create(['doctor_id' => $doctor->id]);
        });
    }
}
