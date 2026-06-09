<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int id
 * @property string name
 * @property string email
 * @property string speciality
 * @property string created_at
 * @property string updated_at
 */
class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'speciality',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function availability()
    {
        return $this->hasMany(Availability::class);
    }
}
