<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Fine;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    /** Dashboard summary */
    public function index()
    {
        // อนุญาตเฉพาะ admin
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Access denied');
        }

        // ===== KPIs (ให้ชื่อเหมือนฝั่งบรรณารักษ์) =====
        $booksCount    = Book::count();
        $usersCount    = User::count();
        $loansActive   = Loan::whereIn('status', ['borrowed', 'overdue'])->count(); // รวม overdue
        $loansReturned = Loan::where('status', 'returned')->count();
        $finesTotal    = (float) Fine::sum('amount');

        // (คงตัวนี้ไว้กรณี view อื่นเรียกใช้)
        $borrowedCount = Loan::count();

        // ===== Top Books (ดึงชื่อหนังสือมาด้วย) =====
        $topBooks = Loan::select('book_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('book_id')
            ->groupBy('book_id')
            ->orderByDesc('total')
            ->with(['book:id,title'])
            ->take(10)
            ->get();

        // ===== กราฟยอดยืมย้อนหลัง 6 เดือน (เติมเดือนที่ไม่มี = 0) =====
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
                'month' => $m->format('M Y'),               // เช่น Jan 2025
                'total' => (int)($found->total ?? 0),
            ];
        });

        // ส่งให้ view
        return view('admin.dashboard', compact(
            'booksCount',
            'usersCount',
            'borrowedCount',
            'finesTotal',
            'loansActive',
            'loansReturned',
            'topBooks',
            'monthly'
        ));
    }
}
