<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /** ===== นักเรียน/ผู้ใช้: ยืมหนังสือ ===== */
    public function borrow(Request $request, Book $book)
    {
        $user = $request->user();
        // อนุญาตเฉพาะ student
        if (!$user || $user->role !== 'student') {
            return back()->with('error', 'เฉพาะนักศึกษาจึงจะยืมหนังสือได้');
        }

        if ($book->available_copies <= 0) {
            return back()->with('error', 'ขออภัย หนังสือเล่มนี้ไม่มีให้ยืมแล้ว');
        }

        DB::transaction(function () use ($book, $user) {
            Loan::create([
                'user_id'     => $user->id,
                'book_id'     => $book->id,
                'status'      => 'borrowed',
                'borrowed_at' => now(),
                'due_at'      => now()->addDays(7),
                'fine_amount' => 0.00,
            ]);

            // ลดเล่มว่าง
            $book->decrement('available_copies');
        });

        return back()->with('success', 'ยืมหนังสือเรียบร้อยแล้ว');
    }

    /** ===== นักเรียน/ผู้ใช้: คืนหนังสือ ===== */
    public function return(Request $request, Loan $loan)
    {
        $user = $request->user();
        // อนุญาตเฉพาะ student และต้องเป็นเจ้าของรายการยืม
        if (!$user || $user->role !== 'student' || $loan->user_id !== $user->id) {
            return back()->with('error', 'คุณไม่มีสิทธิ์คืนรายการนี้');
        }

        if ($loan->status !== 'borrowed') {
            return back()->with('error', 'ไม่สามารถคืนหนังสือที่คืนแล้วได้');
        }

        $fine = 0;
        if (now()->greaterThan($loan->due_at)) {
            $fine = now()->diffInDays($loan->due_at) * 5; // ค่าปรับวันละ 5 บาท
        }

        DB::transaction(function () use ($loan, $fine) {
            // 1) ปิดรายการยืม
            $loan->update([
                'status'      => 'returned',
                'returned_at' => now(),
                'fine_amount' => $fine,
            ]);

            // 2) เพิ่มเล่มว่าง (lock book กันชนพร้อมกัน)
            $book = $loan->book()->lockForUpdate()->first();
            $book->increment('available_copies');

            // 3) ✅ เลื่อนคิวจองถัดไปของเล่มนี้ให้พร้อมรับ
            Reservation::promoteNextFor($book->id);
        });

        return back()->with('success', 'คืนหนังสือเรียบร้อย (ระบบอนุมัติคิวถัดไปอัตโนมัติ)');
    }

    /** ===== นักเรียน/ผู้ใช้: ดูประวัติยืมของฉัน ===== */
    public function myLoans()
    {
        $loans = Loan::where('user_id', Auth::id())
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->paginate(8);

        return view('loans.mine', compact('loans'));
    }

    /** ===== บรรณารักษ์: ดูรายการยืมทั้งหมด ===== */
    public function index()
    {
        $loans = Loan::with(['book', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('librarian.loans.index', compact('loans'));
    }
}
