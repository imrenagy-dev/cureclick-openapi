<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int id
 * @property int doctor_id
 * @property string starts_at
 * @property string ends_at
 * @property int slot
 * @property string created_at
 * @property string updated_at
 */
class Availability extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'starts_at',
        'ends_at',
        'slot',
    ];

    protected $casts = [
        'slot' => 'integer',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
