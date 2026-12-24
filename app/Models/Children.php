<?php

namespace App\Models;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\Model;

class Children extends Model
{
    protected $table = 'children';

    protected $fillable = [
        'parent_id',
        'name',
        'date_of_birth',
        'gender',
        'birth_certificate_number'
    ];

    public function parent()
    {
        return $this->belongsTo(Parents::class, 'parent_id');
    }

    public function appointments()
{
    return $this->hasMany(Appointment::class, 'child_id');
}
}