<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Appointment;
class Parents extends Model
{
    protected $table = 'parents';

    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'profile_image'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function children()
    {
        return $this->hasMany(Children::class, 'parent_id');
    }

    public function appointments()
{
    return $this->hasMany(Appointment::class, 'parent_id');
}
}