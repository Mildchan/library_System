<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class LoanReminderSoonMail extends Mailable
{
    public $loan;

    public function __construct($loan)
    {
        $this->loan = $loan;
    }

    public function build()
    {
        return $this->subject('แจ้งเตือน: ใกล้ถึงกำหนดคืนหนังสือ')
                    ->view('emails.loan_reminder_soon');
    }
}
