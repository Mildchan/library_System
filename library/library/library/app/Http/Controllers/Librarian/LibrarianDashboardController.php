<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Loan;
use App\Models\Fine;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class LibrarianDashboardController extends Controller
{
    public function index()
    {
        // ===== KPIs =====
        $booksCount    = Book::count();
        $usersCount    = User::count();
        // รวมกำลังยืม + เกินกำหนด เป็น "รายการที่กำลังยืม"
        $loansActive   = Loan::whereIn('status', ['borrowed', 'overdue'])->count();
        $loansReturned = Loan::where('status', 'returned')->count();
        $finesTotal    = (float) Fine::sum('amount');

        // ===== Top Books (10 อันดับ) =====
        $topBooks = Loan::select('book_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('book_id')
            ->groupBy('book_id')
            ->orderByDesc('total')
            ->with(['book:id,title'])
            ->take(10)
            ->get();

        // ===== สถิติรายเดือนย้อนหลัง 6 เดือน (เติมเดือนที่ไม่มีให้เป็น 0) =====
        $from = now()->startOfMonth()->subMonths(5); // รวมเดือนปัจจุบัน = 6 เดือน
        $raw = Loan::select(
                DB::raw('DATE_FORMAT(borrowed_at, "%Y-%m") as ym'),
                DB::raw('COUNT(*) as total')
            )
            ->whereNotNull('borrowed_at')
            ->where('borrowed_at', '>=', $from)
            ->groupBy('ym')
            ->orderBy('ym')
            ->get();

        $months = collect(range(0, 5))->map(fn ($i) => (clone $from)->addMonths($i));
        $monthly = $months->map(function (Carbon $m) use ($raw) {
            $ym = $m->format('Y-m');
            $found = $raw->firstWhere('ym', $ym);
            return (object)[
                'month' => $m->format('M Y'),
                'total' => (int)($found->total ?? 0),
            ];
        });

        return view('librarian.dashboard', compact(
            'booksCount',
            'usersCount',
            'loansActive',
            'loansReturned',
            'finesTotal',
            'topBooks',
            'monthly'
        ));
    }
}
