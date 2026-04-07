<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Loan;
use Illuminate\Support\Facades\Mail;
use App\Mail\DueSoonMail;
use Carbon\Carbon;

class SendDueSoonEmails extends Command
{
    protected $signature = 'library:due-soon';
    protected $description = 'ส่งอีเมลแจ้งเตือนรายการที่ต้องคืนพรุ่งนี้';

    public function handle()
    {
        $targetDate = Carbon::now()->addDay()->toDateString();

        $loans = Loan::with(['user','book'])
            ->where('status', 'borrowed')
            ->whereDate('due_at', $targetDate)
            ->get();

        foreach ($loans as $loan) {
            $user = $loan->user;
            if (!$user || !$user->email) continue;
            Mail::to($user->email)->send(new DueSoonMail($loan));
        }

        $this->info('due-soon sent: '.$loans->count());
        return Command::SUCCESS;
    }
}
