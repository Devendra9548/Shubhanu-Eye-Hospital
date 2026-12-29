<?php
// app/Http/Controllers/EyeCareBookingController.php

namespace App\Http\Controllers;

use App\Mail\EyeCareBookingMail;
use App\Models\EyeCareBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EyeCareBookingController extends Controller
{
    public function store(Request $req)
    {
        $data = $req->validate([
            'city'      => 'required|in:Haldwani,Almora,Bageshwar',
            'date'      => 'required|date|after_or_equal:today',
            'slot'      => 'required|string|max:50',
            'specialty' => 'required|string|max:255',
            'name'      => 'required|string|max:255',
            'phone'     => ['required', 'regex:/^[6-9]\d{9}$/'],
            'age'       => 'required|integer|min:1|max:110',
            'gender'    => 'required|in:Male,Female,Other',
        ]);

        EyeCareBooking::create($data);

        // Response turant jayega, mail uske baad send hoga
        dispatch(function () use ($data) {
            Mail::to(['shubhanuforwebsite@gmail.com', 'web.thakurdeva@gmail.com'])
                ->send(new EyeCareBookingMail($data));
        })->afterResponse();

        return response()->json(['ok' => true]);
    }
}
