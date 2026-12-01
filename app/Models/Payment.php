<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
    'invoice_number', 'appointment_id', 'patient_id',
    'amount', 'payment_method', 'status'
];

public function appointment()
{
    return $this->belongsTo(Appointment::class);
}

public function patient()
{
    return $this->belongsTo(Patient::class);
}

}
