<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class LoanDueTodayMail extends Mailable
{
    public $loan;

    public function __construct($loan)
    {
        $this->loan = $loan;
    }

    public function build()
    {
        return $this->subject('ครบกำหนดคืนหนังสือวันนี้')
                    ->view('emails.loan_due_today');
    }
}
