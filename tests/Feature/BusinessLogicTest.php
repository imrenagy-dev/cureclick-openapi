<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

class BusinessLogicTest extends TestCase
{
    use RefreshDatabase;

    // -------------------------------------------------------------------------
    // Shared helpers
    // -------------------------------------------------------------------------

    private function availability(array $overrides = []): Availability
    {
        $base = new \DateTimeImmutable('+1 month');
        return Availability::factory()->create(array_merge([
            'starts_at' => $base->setTime(8, 0)->format('Y-m-d H:i:s'),
            'ends_at' => $base->setTime(17, 0)->format('Y-m-d H:i:s'),
            'slot' => 30,
        ], $overrides));
    }

    private function bookPayload(Availability $availability, string $startH, string $endH, Patient $patient): array
    {
        $base = new \DateTimeImmutable('+1 month');
        [$sh, $sm] = explode(':', $startH);
        [$eh, $em] = explode(':', $endH);

        return [
            'doctor_id' => $availability->doctor_id,
            'patient_id' => $patient->id,
            'availability_id' => $availability->id,
            'start_time' => $base->setTime((int)$sh, (int)$sm)->format('Y-m-d H:i:s'),
            'end_time' => $base->setTime((int)$eh, (int)$em)->format('Y-m-d H:i:s'),
        ];
    }

    // -------------------------------------------------------------------------
    // A doctor may schedule appointments only in the future.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_cannot_add_availability_in_the_past(): void
    {
        $doctor = Doctor::factory()->create();
        $past = new \DateTimeImmutable('-1 year');

        $this->postJson('/api/availability', [
            'doctor_id' => $doctor->id,
            'starts_at' => $past->setTime(9, 0)->format('Y-m-d H:i:s'),
            'ends_at' => $past->setTime(17, 0)->format('Y-m-d H:i:s'),
            'slot' => 30,
        ])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['starts_at']]);
    }

    #[Group('business')]
    public function test_can_add_availability_in_the_future(): void
    {
        $doctor = Doctor::factory()->create();
        $future = new \DateTimeImmutable('+1 month');

        $this->postJson('/api/availability', [
            'doctor_id' => $doctor->id,
            'starts_at' => $future->setTime(9, 0)->format('Y-m-d H:i:s'),
            'ends_at' => $future->setTime(17, 0)->format('Y-m-d H:i:s'),
            'slot' => 30,
        ])
            ->assertStatus(201);
    }

    // -------------------------------------------------------------------------
    // Same-doctor availabilities may not overlap.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_doctor_cannot_have_two_availabilities_at_same_time(): void
    {
        $doctor = Doctor::factory()->create();
        $base = new \DateTimeImmutable('+1 month');

        Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'starts_at' => $base->setTime(8, 0)->format('Y-m-d H:i:s'),
            'ends_at' => $base->setTime(12, 0)->format('Y-m-d H:i:s'),
            'slot' => 30,
        ]);

        $this->postJson('/api/availability', [
            'doctor_id' => $doctor->id,
            'starts_at' => $base->setTime(10, 0)->format('Y-m-d H:i:s'),
            'ends_at' => $base->setTime(14, 0)->format('Y-m-d H:i:s'),
            'slot' => 30,
        ])
            ->assertStatus(422);
    }

    #[Group('business')]
    public function test_doctor_can_have_availabilities_at_different_times(): void
    {
        $doctor = Doctor::factory()->create();
        $base = new \DateTimeImmutable('+1 month');

        Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'starts_at' => $base->setTime(8, 0)->format('Y-m-d H:i:s'),
            'ends_at' => $base->setTime(12, 0)->format('Y-m-d H:i:s'),
            'slot' => 30,
        ]);

        $this->postJson('/api/availability', [
            'doctor_id' => $doctor->id,
            'starts_at' => $base->setTime(13, 0)->format('Y-m-d H:i:s'),
            'ends_at' => $base->setTime(17, 0)->format('Y-m-d H:i:s'),
            'slot' => 30,
        ])
            ->assertStatus(201);
    }

    // -------------------------------------------------------------------------
    // Minimum duration: 30 minutes.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_availability_must_be_at_least_30_minutes(): void
    {
        $doctor = Doctor::factory()->create();
        $base = new \DateTimeImmutable('+1 month');
        $start = $base->setTime(9, 0);

        $this->postJson('/api/availability', [
            'doctor_id' => $doctor->id,
            'starts_at' => $start->format('Y-m-d H:i:s'),
            'ends_at' => $start->modify('+20 minutes')->format('Y-m-d H:i:s'),
            'slot' => 20,
        ])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['ends_at']]);
    }

    #[Group('business')]
    public function test_slot_must_be_at_least_30_minutes(): void
    {
        $doctor = Doctor::factory()->create();
        $base = new \DateTimeImmutable('+1 month');

        $this->postJson('/api/availability', [
            'doctor_id' => $doctor->id,
            'starts_at' => $base->setTime(9, 0)->format('Y-m-d H:i:s'),
            'ends_at' => $base->setTime(17, 0)->format('Y-m-d H:i:s'),
            'slot' => 15,
        ])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['slot']]);
    }

    // -------------------------------------------------------------------------
    // A patient may only book a free (not already taken) slot.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_taken_slot_cannot_be_booked(): void
    {
        $availability = $this->availability();
        $patient1 = Patient::factory()->create();
        $patient2 = Patient::factory()->create();

        Appointment::factory()->create([
            'availability_id' => $availability->id,
            'doctor_id' => $availability->doctor_id,
            'start_time' => (new \DateTimeImmutable('+1 month'))->setTime(9, 0)->format('Y-m-d H:i:s'),
            'end_time' => (new \DateTimeImmutable('+1 month'))->setTime(9, 30)->format('Y-m-d H:i:s'),
            'status' => 'confirmed',
        ]);

        $this->postJson('/api/appointment', $this->bookPayload($availability, '9:00', '9:30', $patient2))
            ->assertStatus(422);
    }

    #[Group('business')]
    public function test_cancelled_slot_can_be_booked_again(): void
    {
        $availability = $this->availability();
        $patient1 = Patient::factory()->create();
        $patient2 = Patient::factory()->create();

        Appointment::factory()->create([
            'availability_id' => $availability->id,
            'doctor_id' => $availability->doctor_id,
            'start_time' => (new \DateTimeImmutable('+1 month'))->setTime(9, 0)->format('Y-m-d H:i:s'),
            'end_time' => (new \DateTimeImmutable('+1 month'))->setTime(9, 30)->format('Y-m-d H:i:s'),
            'status' => 'cancelled',
        ]);

        $this->postJson('/api/appointment', $this->bookPayload($availability, '9:00', '9:30', $patient2))
            ->assertStatus(201);
    }

    // -------------------------------------------------------------------------
    // Appointments may only be made for the future.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_cannot_book_appointment_in_the_past(): void
    {
        $availability = $this->availability();
        $patient = Patient::factory()->create();

        $this->postJson('/api/appointment', [
            'doctor_id' => $availability->doctor_id,
            'patient_id' => $patient->id,
            'availability_id' => $availability->id,
            'start_time' => (new \DateTimeImmutable('-1 day'))->format('Y-m-d H:i:s'),
            'end_time' => (new \DateTimeImmutable('-1 day'))->modify('+30 minutes')->format('Y-m-d H:i:s'),
        ])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['start_time']]);
    }

    // -------------------------------------------------------------------------
    // A patient cannot book two appointments at the same time,
    //           even with different doctors.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_patient_cannot_book_two_appointments_at_same_time(): void
    {
        $patient = Patient::factory()->create();
        $availability1 = $this->availability();
        $availability2 = $this->availability();

        Appointment::factory()->create([
            'patient_id' => $patient->id,
            'availability_id' => $availability1->id,
            'doctor_id' => $availability1->doctor_id,
            'start_time' => (new \DateTimeImmutable('+1 month'))->setTime(9, 0)->format('Y-m-d H:i:s'),
            'end_time' => (new \DateTimeImmutable('+1 month'))->setTime(9, 30)->format('Y-m-d H:i:s'),
            'status' => 'confirmed',
        ]);

        $this->postJson('/api/appointment', $this->bookPayload($availability2, '9:00', '9:30', $patient))
            ->assertStatus(422);
    }

    // -------------------------------------------------------------------------
    // Status is always (pending) on creation.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_new_appointment_starts_as_pending(): void
    {
        $availability = $this->availability();
        $patient = Patient::factory()->create();

        $this->postJson('/api/appointment', $this->bookPayload($availability, '9:00', '9:30', $patient))
            ->assertStatus(201);

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'status' => 'pending',
        ]);
    }

    #[Group('business')]
    public function test_given_status_is_ignored_and_set_to_pending(): void
    {
        $availability = $this->availability();
        $patient = Patient::factory()->create();

        $payload = $this->bookPayload($availability, '9:00', '9:30', $patient);
        $payload['status'] = 'confirmed';

        $this->postJson('/api/appointment', $payload)
            ->assertStatus(201);

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'status' => 'pending',
        ]);
    }

    // -------------------------------------------------------------------------
    // Pending -> confirmed.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_pending_appointment_can_be_confirmed(): void
    {
        $appointment = Appointment::factory()->create(['status' => 'pending']);

        $this->putJson("/api/appointment/{$appointment->id}", ['status' => 'confirmed'])
            ->assertStatus(200);

        $this->assertDatabaseHas('appointments', ['id' => $appointment->id, 'status' => 'confirmed']);
    }

    // -------------------------------------------------------------------------
    // pending -> cancelled (requires cancel_reason).
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_pending_appointment_can_be_cancelled(): void
    {
        $appointment = Appointment::factory()->create(['status' => 'pending']);

        $this->putJson("/api/appointment/{$appointment->id}", [
            'status' => 'cancelled',
            'cancel_reason' => 'Patient requested cancellation.',
        ])
            ->assertStatus(200);

        $this->assertDatabaseHas('appointments', ['id' => $appointment->id, 'status' => 'cancelled']);
    }

    #[Group('business')]
    public function test_cancelling_requires_a_reason(): void
    {
        $appointment = Appointment::factory()->create(['status' => 'pending']);

        $this->putJson("/api/appointment/{$appointment->id}", ['status' => 'cancelled'])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['cancel_reason']]);
    }

    // -------------------------------------------------------------------------
    // confirmed -> completed.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_confirmed_appointment_can_be_completed(): void
    {
        $appointment = Appointment::factory()->create([
            'status' => 'confirmed',
            'start_time' => (new \DateTimeImmutable('+48 hours'))->format('Y-m-d H:i:s'),
        ]);

        $this->putJson("/api/appointment/{$appointment->id}", ['status' => 'completed'])
            ->assertStatus(200);

        $this->assertDatabaseHas('appointments', ['id' => $appointment->id, 'status' => 'completed']);
    }

    // -------------------------------------------------------------------------
    // confirmed -> cancelled only 24 hours before.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_confirmed_can_cancel_if_more_than_24h_before(): void
    {
        $appointment = Appointment::factory()->create([
            'status' => 'confirmed',
            'start_time' => (new \DateTimeImmutable('+48 hours'))->format('Y-m-d H:i:s'),
            'end_time' => (new \DateTimeImmutable('+49 hours'))->format('Y-m-d H:i:s'),
        ]);

        $this->putJson("/api/appointment/{$appointment->id}", [
            'status' => 'cancelled',
            'cancel_reason' => 'Doctor unavailable.',
        ])
            ->assertStatus(200);
    }

    #[Group('business')]
    public function test_confirmed_cannot_cancel_if_less_than_24h_before(): void
    {
        $appointment = Appointment::factory()->create([
            'status' => 'confirmed',
            'start_time' => (new \DateTimeImmutable('+1 hour'))->format('Y-m-d H:i:s'),
            'end_time' => (new \DateTimeImmutable('+2 hours'))->format('Y-m-d H:i:s'),
        ]);

        $this->putJson("/api/appointment/{$appointment->id}", [
            'status' => 'cancelled',
            'cancel_reason' => 'Too late.',
        ])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['status']]);
    }

    // -------------------------------------------------------------------------
    // completed and cancelled are final statuses.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_completed_appointment_cannot_be_changed(): void
    {
        $appointment = Appointment::factory()->create(['status' => 'completed']);

        foreach (['pending', 'confirmed', 'cancelled'] as $status) {
            $this->putJson("/api/appointment/{$appointment->id}", ['status' => $status])
                ->assertStatus(422, "completed -> {$status} should be rejected");
        }
    }

    #[Group('business')]
    public function test_cancelled_appointment_cannot_be_changed(): void
    {
        $appointment = Appointment::factory()->create(['status' => 'cancelled']);

        foreach (['pending', 'confirmed', 'completed'] as $status) {
            $this->putJson("/api/appointment/{$appointment->id}", ['status' => $status])
                ->assertStatus(422, "cancelled -> {$status} should be rejected");
        }
    }

    // -------------------------------------------------------------------------
    // List free slots filterable by doctor and/or date range, paginated.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_can_filter_slots_by_doctor(): void
    {
        $base = new \DateTimeImmutable('+1 month');
        $target = Doctor::factory()->create();

        Availability::factory()->create([
            'doctor_id' => $target->id,
            'starts_at' => $base->setTime(9, 0)->format('Y-m-d H:i:s'),
            'ends_at' => $base->setTime(11, 0)->format('Y-m-d H:i:s'),
            'slot' => 30,
        ]);
        $this->availability(); // different doctor

        $this->getJson("/api/slots?doctor_id={$target->id}")
            ->assertStatus(200)
            ->assertJsonCount(4, 'data');
    }

    #[Group('business')]
    public function test_can_filter_slots_by_date(): void
    {
        $base = new \DateTimeImmutable('+1 month');
        $this->availability([
            'starts_at' => $base->setTime(8, 0)->format('Y-m-d H:i:s'),
            'ends_at' => $base->setTime(10, 0)->format('Y-m-d H:i:s'),
        ]);

        $dateFrom = $base->setTime(7, 0)->format('Y-m-d H:i:s');
        $dateTo = $base->setTime(11, 0)->format('Y-m-d H:i:s');

        $this->getJson("/api/slots?date_from={$dateFrom}&date_to={$dateTo}")
            ->assertStatus(200)
            ->assertJsonCount(4, 'data');
    }

    #[Group('business')]
    public function test_slots_come_in_pages(): void
    {
        $this->availability();

        $this->getJson('/api/slots?per_page=5&page=1')
            ->assertStatus(200)
            ->assertJsonCount(5, 'data')
            ->assertJsonStructure(['meta' => ['current_page', 'last_page', 'per_page', 'total']]);
    }

    // -------------------------------------------------------------------------
    // List patient appointments filterable by status.
    // -------------------------------------------------------------------------

    #[Group('business')]
    public function test_can_filter_patient_appointments_by_status(): void
    {
        $patient = Patient::factory()->create();
        Appointment::factory(2)->create(['patient_id' => $patient->id, 'status' => 'pending']);
        Appointment::factory()->create(['patient_id' => $patient->id, 'status' => 'confirmed']);
        Appointment::factory()->create(['patient_id' => $patient->id, 'status' => 'cancelled']);

        $this->getJson("/api/patient/{$patient->id}/appointments?status=pending")
            ->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    #[Group('business')]
    public function test_patient_appointments_returns_all_without_filter(): void
    {
        $patient = Patient::factory()->create();
        Appointment::factory(3)->create(['patient_id' => $patient->id]);

        $this->getJson("/api/patient/{$patient->id}/appointments")
            ->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }
}


