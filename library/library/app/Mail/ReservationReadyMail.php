<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ReservationReadyMail extends Mailable
{
    public $reservation;

    public function __construct($reservation)
    {
        $this->reservation = $reservation;
    }

    public function build()
    {
        return $this->subject('หนังสือที่คุณจองพร้อมให้ยืมแล้ว')
                    ->view('emails.reservation_ready');
    }
}
