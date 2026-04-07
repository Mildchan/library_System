<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

use App\Models\Loan;
use App\Mail\LoanReminderSoonMail;
use App\Mail\LoanDueTodayMail;
use App\Mail\LoanOverdueMail;

class LoanEmailScheduler extends Command
{
    protected $signature = 'library:loan-emails';
    protected $description = 'ส่งอีเมลแจ้งเตือนสถานะการยืม (ใกล้ครบกำหนด / ครบกำหนดวันนี้ / เลยกำหนด)';

    public function handle()
    {
        $this->info('กำลังประมวลผลแจ้งเตือนอีเมล...');

        $today    = now()->startOfDay()->toDateString();
        $tomorrow = now()->addDay()->startOfDay()->toDateString();

        // 1) ใกล้ถึงกำหนด: due_at = พรุ่งนี้
        $soonLoans = Loan::where('status','borrowed')
            ->whereDate('due_at', $tomorrow)
            ->get();

        foreach($soonLoans as $loan){
            Mail::to($loan->user->email)->send(new LoanReminderSoonMail($loan));
            $this->line("ส่งเมลใกล้ครบกำหนดให้ {$loan->user->email}");
        }

        // 2) ถึงกำหนดวันนี้: due_at = วันนี้
        $dueTodayLoans = Loan::where('status','borrowed')
            ->whereDate('due_at', $today)
            ->get();

        foreach($dueTodayLoans as $loan){
            Mail::to($loan->user->email)->send(new LoanDueTodayMail($loan));
            $this->line("ส่งเมลครบกำหนดวันนี้ให้ {$loan->user->email}");
        }

        // 3) เลยกำหนด: due_at < วันนี้
        $overdueLoans = Loan::where('status','borrowed')
            ->whereDate('due_at','<', $today)
            ->get();

        foreach($overdueLoans as $loan){
            Mail::to($loan->user->email)->send(new LoanOverdueMail($loan));
            $this->line("ส่งเมลเลยกำหนดให้ {$loan->user->email}");
        }

        $this->info('เสร็จสิ้น');
        return Command::SUCCESS;
    }
}
