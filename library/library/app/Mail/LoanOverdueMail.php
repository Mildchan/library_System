<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class LoanOverdueMail extends Mailable
{
    public $loan;
    public $daysLate;

    public function __construct($loan)
    {
        $this->loan = $loan;
        $this->daysLate = now()->diffInDays($loan->due_at);
    }

    public function build()
    {
        return $this->subject('เกินกำหนดคืนหนังสือ')
                    ->view('emails.loan_overdue');
    }
}
