<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $doctor_id
 * @property int $patient_id
 * @property int $availability_id
 * @property string $start_time
 * @property string $end_time
 * @property string $status
 * @property string $cancel_reason
 * @property string $created_at
 * @property string $updated_at
 */
class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'availability_id',
        'start_time',
        'end_time',
        'status',
        'cancel_reason',
    ];

    public function canTransitionTo(string $status): bool
    {
        $allowed = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['completed', 'cancelled'],
        ];

        if (!in_array($status, $allowed[$this->status] ?? [])) {
            return false;
        }

        if ($this->status === 'confirmed' && $status === 'cancelled') {
            if (!$this->start_time) {
                return false;
            }
            return new \DateTimeImmutable($this->start_time) > new \DateTimeImmutable('+24 hours');
        }

        return true;
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
