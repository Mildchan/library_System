<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Loan;
use Illuminate\Support\Facades\Mail;
use App\Mail\DueTodayMail;
use Carbon\Carbon;

class SendDueTodayEmails extends Command
{
    protected $signature = 'library:due-today';
    protected $description = 'ส่งอีเมลแจ้งเตือนรายการที่ครบกำหนดคืนวันนี้';

    public function handle()
    {
        $today = Carbon::now()->toDateString();

        $loans = Loan::with(['user','book'])
            ->where('status', 'borrowed')
            ->whereDate('due_at', $today)
            ->get();

        foreach ($loans as $loan) {
            $user = $loan->user;
            if (!$user || !$user->email) continue;
            Mail::to($user->email)->send(new DueTodayMail($loan));
        }

        $this->info('due-today sent: '.$loans->count());
        return Command::SUCCESS;
    }
}
