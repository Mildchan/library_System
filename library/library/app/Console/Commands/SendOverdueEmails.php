<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Loan;
use Illuminate\Support\Facades\Mail;
use App\Mail\OverdueMail;
use Carbon\Carbon;

class SendOverdueEmails extends Command
{
    protected $signature = 'library:overdue';
    protected $description = 'ส่งอีเมลแจ้งเตือนรายการที่เกินกำหนดคืนแล้ว';

    public function handle()
    {
        $today = Carbon::now()->toDateString();

        $loans = Loan::with(['user','book'])
            ->where('status', 'borrowed') // ยังไม่คืน
            ->whereDate('due_at', '<', $today)
            ->get();

        foreach ($loans as $loan) {
            $user = $loan->user;
            if (!$user || !$user->email) continue;
            Mail::to($user->email)->send(new OverdueMail($loan));
        }

        $this->info('overdue sent: '.$loans->count());
        return Command::SUCCESS;
    }
}
