<?php
// app/Mail/EyeCareBookingMail.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EyeCareBookingMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct(array $booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
        return $this->subject('New Eye Care Appointment - ' . $this->booking['city'])
                    ->view('emails.eyecare-booking');
    }
}
