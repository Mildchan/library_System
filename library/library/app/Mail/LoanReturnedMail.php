<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class LoanReturnedMail extends Mailable
{
    public $loan;
    public $lateDays;

    public function __construct($loan, $lateDays)
    {
        $this->loan = $loan;
        $this->lateDays = $lateDays;
    }

    public function build()
    {
        return $this->subject('สรุปการคืนหนังสือ')
                    ->view('emails.loan_returned');
    }
}
