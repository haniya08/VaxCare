<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'parent_id',
        'child_id',
        'hospital_id',
        'vaccine_name',
        'appointment_date',
        'appointment_time',
        'status',
        'approved_by',
        'approved_at',
        'admin_note',
        'vaccination_status',
        'vaccination_notes',
        'completed_at',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function parent()
    {
        return $this->belongsTo(Parents::class, 'parent_id');
    }

    public function child()
    {
        return $this->belongsTo(Children::class, 'child_id');
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'hospital_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
