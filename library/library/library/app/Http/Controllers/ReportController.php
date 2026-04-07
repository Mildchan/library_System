<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Fine;
use App\Models\Reservation;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'books'        => Book::count(),
            'borrowed'     => Loan::where('status', 'borrowed')->count(),
            'reservations' => Reservation::count(),
            'fines'        => Fine::sum('amount'),
        ];

        $loans = Loan::with(['book', 'user'])
            ->orderBy('borrowed_at', 'desc')
            ->paginate(10);

        return view('admin.reports.index', compact('stats', 'loans'));
    }
}



