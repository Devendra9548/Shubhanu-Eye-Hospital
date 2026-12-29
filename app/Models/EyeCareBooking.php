<?php
// app/Models/EyeCareBooking.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EyeCareBooking extends Model
{
    protected $fillable = ['city', 'date', 'slot', 'specialty', 'name', 'phone', 'age', 'gender'];
}
