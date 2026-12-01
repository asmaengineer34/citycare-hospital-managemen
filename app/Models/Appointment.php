<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
'patient_id', 'doctor_id', 'appointment_date', 'time_slot',
    'reason', 'blood_pressure', 'temperature', 'pulse', 'weight',
    'doctor_notes', 'status'
];

public function patient()
{
    return $this->belongsTo(Patient::class);
}

public function doctor()
{
    return $this->belongsTo(Doctor::class);
}
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    

}
