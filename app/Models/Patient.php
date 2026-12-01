<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
    'patient_code', 'full_name', 'gender', 'date_of_birth',
    'phone', 'email', 'blood_group', 'address'
];

}
