<?php

namespace App\Models;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = [
        'user_id',
        'hospital_name',
        'address',
        'location',
        'phone',
        'profile_image',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function appointments()
{
    return $this->hasMany(Appointment::class, 'hospital_id');
}
}