<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class LoanCreatedMail extends Mailable
{
    public $loan;

    public function __construct($loan)
    {
        $this->loan = $loan;
    }

    public function build()
    {
        return $this->subject('ยืนยันการยืมหนังสือ')
                    ->view('emails.loan_created');
    }
}
