<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// >>> เพิ่มเพื่อส่งอีเมล
use Illuminate\Support\Facades\Mail;
use App\Mail\LoanCreatedMail;
use App\Mail\LoanReturnedMail;
use App\Mail\ReservationReadyMail;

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

        try {

            // >>> เพิ่มเพื่อส่งอีเมล: เก็บ loan ที่สร้างขึ้นมาในตัวแปรด้านนอก
            $createdLoan = null;

            DB::transaction(function () use ($user, $book, &$createdLoan) {
                // ล็อกแถวหนังสือป้องกันกดพร้อมกัน
                $b = Book::whereKey($book->id)->lockForUpdate()->first();

                if ($b->available_copies <= 0) {
                    throw new \Exception('ขออภัย หนังสือเล่มนี้ไม่มีให้ยืมแล้ว');
                }

                // (ทางเลือก) ป้องกันยืมเล่มเดิมค้างอยู่
                $hasOpen = Loan::where('user_id', $user->id)
                    ->where('book_id', $b->id)
                    ->where('status', 'borrowed')
                    ->exists();
                if ($hasOpen) {
                    throw new \Exception('คุณมีการยืมเล่มนี้ค้างอยู่แล้ว');
                }

                // สร้างรายการยืม
                $createdLoan = Loan::create([
                    'user_id'     => $user->id,
                    'book_id'     => $b->id,
                    'status'      => 'borrowed',
                    'borrowed_at' => now(),
                    'due_at'      => now()->addDays(7),
                    'fine_amount' => 0.00,
                ]);

                // ลดเล่มว่าง 1 (ไม่ให้ติดลบ)
                if ($b->available_copies > 0) {
                    $b->decrement('available_copies', 1);
                }
            });

            // >>> เพิ่มเพื่อส่งอีเมล: ส่งเมลยืนยันการยืม
            // ต้องโหลดความสัมพันธ์ user/book เพราะ Mailable ใช้ $loan->user->name, $loan->book->title
            if ($createdLoan) {
                $createdLoan->load(['user','book']);
                if ($createdLoan->user && $createdLoan->user->email) {
                    Mail::to($createdLoan->user->email)
                        ->send(new LoanCreatedMail($createdLoan));
                }
            }

            return back()->with('success', 'ยืมหนังสือเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage() ?: 'ยืมหนังสือไม่สำเร็จ');
        }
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

        // คำนวณค่าปรับ
        $overdueDays = 0;
        if (now()->greaterThan($loan->due_at)) {
            // diff โดยยึด $loan->due_at -> now()
            $overdueDays = $loan->due_at->diffInDays(now());
        }
        $fine = $overdueDays * 5; // วันละ 5 บาท

        try {

            // >>> เพิ่มเพื่อส่งอีเมล:
            // จะใช้สำเนา loan หลังอัปเดต เพื่อส่งเมลสรุปคืน + ดูสถานะจอง
            $updatedLoan = null;
            $reservationThatGotReady = null;

            DB::transaction(function () use ($loan, $fine, &$updatedLoan, &$reservationThatGotReady) {
                // ล็อกหนังสือก่อน
                $b = Book::whereKey($loan->book_id)->lockForUpdate()->first();

                // ปิดรายการยืม
                $loan->update([
                    'status'      => 'returned',
                    'returned_at' => now(),
                    'fine_amount' => $fine,
                ]);

                // เก็บ loan หลังอัปเดตไว้ใช้ส่งเมล
                $updatedLoan = $loan->fresh(['user','book']);

                // เพิ่มเล่มว่าง 1 แต่ไม่ให้เกินจำนวนทั้งหมด
                if ($b->available_copies < $b->total_copies) {
                    $b->increment('available_copies', 1);
                }

                // (ถ้ามีระบบคิว) ดันคิวถัดไปให้พร้อมรับอัตโนมัติ
                // เดิมคุณเรียก Reservation::promoteNextFor($b->id)
                // แต่ในอีเมลเราต้องรู้ว่าคิวไหนถูก promote เพื่อส่งเมลแจ้ง "พร้อมรับแล้ว"
                // เพราะงั้นเราจะพยายาม promote ด้วย logic ภายในนี้โดยตรง
                // ถ้าคุณอยากใช้ promoteNextFor() เหมือนเดิม คุณยังใช้ได้
                // ผมจะไม่ลบของเดิม แค่เพิ่ม flow ถ้าไม่มี method นั้น
                if (method_exists(Reservation::class, 'promoteNextFor')) {

                    Reservation::promoteNextFor($b->id);

                } else {
                    // fallback: หา reservation คนแรกที่ pending แล้วอัปเดตเป็น ready
                    $next = Reservation::with(['user','book'])
                        ->where('book_id', $b->id)
                        ->where('status', 'pending')
                        ->orderBy('queue_no', 'asc')
                        ->lockForUpdate()
                        ->first();

                    if ($next) {
                        $next->status      = 'ready';
                        $next->ready_at    = now();
                        $next->expired_at  = now()->addDay(); // ให้เวลามารับ 1 วัน
                        $next->save();

                        $reservationThatGotReady = $next->fresh(['user','book']);
                    }
                }
            });

            // >>> เพิ่มเพื่อส่งอีเมล: เมลสรุปการคืน + ค่าปรับ
            if ($updatedLoan && $updatedLoan->user && $updatedLoan->user->email) {
                Mail::to($updatedLoan->user->email)
                    ->send(new LoanReturnedMail($updatedLoan, $overdueDays));
            }

            // >>> เพิ่มเพื่อส่งอีเมล: เมลแจ้งคนที่จองว่า "หนังสือพร้อมรับแล้ว"
            if ($reservationThatGotReady &&
                $reservationThatGotReady->user &&
                $reservationThatGotReady->user->email) {

                Mail::to($reservationThatGotReady->user->email)
                    ->send(new ReservationReadyMail($reservationThatGotReady));
            }

            return back()->with('success', 'คืนหนังสือเรียบร้อย (ระบบอนุมัติคิวถัดไปอัตโนมัติ)');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage() ?: 'คืนหนังสือไม่สำเร็จ');
        }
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
