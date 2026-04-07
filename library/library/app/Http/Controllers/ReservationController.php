<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    /** ✅ แสดงรายการจองของผู้ดูแลระบบ */
    public function adminIndex()
    {
        $reservations = Reservation::with(['book', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.reservations.index', compact('reservations'));
    }

    /** ✅ แสดงรายการจองของบรรณารักษ์ */
    public function index()
    {
        $reservations = Reservation::with(['book', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('librarian.reservations.index', compact('reservations'));
    }

    /** ✅ จองหนังสือ (อนุญาตเฉพาะ student) */
    public function store(Request $r, Book $book)
    {
        $user = $r->user();
        if (!$user || $user->role !== 'student') {
            return back()->with('error', 'เฉพาะนักศึกษาจึงจะจองหนังสือได้');
        }

        // ❌ ป้องกันจองซ้ำ
        $exists = Reservation::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'ready'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'คุณมีการจองเล่มนี้อยู่แล้ว');
        }

        // ❌ ถ้าหนังสือยังว่าง → แนะนำให้ยืมแทน
        if ($book->available_copies > 0) {
            return back()->with('error', 'หนังสือยังมีให้ยืมอยู่ กรุณากดยืมแทน');
        }

        // ✅ บันทึกการจองใหม่
        try {
            DB::transaction(function () use ($user, $book) {
                $queue = Reservation::where('book_id', $book->id)
                    ->whereIn('status', ['pending', 'ready'])
                    ->count() + 1;

                Reservation::create([
                    'user_id'     => $user->id,
                    'book_id'     => $book->id,
                    'queue_no'    => $queue,
                    'status'      => 'pending',
                    'reserved_at' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'จองไม่สำเร็จ กรุณาลองใหม่');
        }

        return back()->with('ok', 'จองหนังสือสำเร็จ');
    }

    /** ✅ ยกเลิกการจอง (อนุญาตเฉพาะ student เจ้าของรายการ) — ไม่มี cancelled_at */
    public function cancel(Request $r, Reservation $reservation)
    {
        $user = $r->user();
        if (!$user || $user->role !== 'student') {
            return back()->with('error', 'เฉพาะนักศึกษาจึงจะยกเลิกการจองได้');
        }

        // ✅ ต้องเป็นเจ้าของการจอง
        if ($reservation->user_id !== $user->id) {
            abort(403);
        }

        // ✅ ยกเลิกได้เฉพาะสถานะ pending/ready
        if (!in_array($reservation->status, ['pending', 'ready'])) {
            return back()->with('error', 'ไม่สามารถยกเลิกการจองในสถานะนี้ได้');
        }

        try {
            $reservation->update([
                'status' => 'cancelled',
            ]);
        } catch (\Throwable $e) {
            return back()->with('error', 'ยกเลิกไม่สำเร็จ กรุณาลองใหม่');
        }

        return back()->with('ok', 'ยกเลิกการจองเรียบร้อย');
    }

    /** ✅ บรรณารักษ์/แอดมิน: อนุมัติการจองให้เป็น "พร้อมรับ" (ready) */
    public function approve(Reservation $reservation)
    {
        $user = auth()->user();
        if (!$user || !in_array($user->role, ['librarian', 'admin'])) {
            abort(403);
        }

        // อนุมัติได้เฉพาะที่ยัง pending
        if ($reservation->status !== 'pending') {
            return back()->with('error', 'อนุมัติได้เฉพาะรายการที่อยู่ในสถานะ "รอคิว" เท่านั้น');
        }

        try {
            DB::transaction(function () use ($reservation) {
                // เพื่อความถูกต้อง: อนุมัติได้เฉพาะ "คิวแรก" ของเล่มนั้น
                $firstPendingId = Reservation::where('book_id', $reservation->book_id)
                    ->where('status', 'pending')
                    ->orderBy('queue_no')
                    ->orderBy('id')
                    ->value('id');

                if ($firstPendingId !== $reservation->id) {
                    throw new \Exception('มีคิวก่อนหน้านี้อยู่ ต้องอนุมัติเรียงลำดับคิว');
                }

                // ล็อคหนังสือกันข้อมูลแข่งกัน
                $book = Book::where('id', $reservation->book_id)->lockForUpdate()->first();
                if (!$book || $book->available_copies <= 0) {
                    throw new \Exception('หนังสือยังไม่ว่าง (ไม่มีเล่มคงเหลือ)');
                }

                // ลดเล่มคงเหลือ 1 และตั้งสถานะ ready + วันหมดสิทธิ์รับ
                $book->decrement('available_copies');

                $reservation->update([
                    'status'     => 'ready',
                    'ready_at'   => now(),
                    'expired_at' => now()->addDays(3), // ปรับจำนวนวันได้
                ]);
            });

            return back()->with('ok', 'อนุมัติสำเร็จ: หนังสือพร้อมให้ผู้จองมารับแล้ว');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /** ✅ ผู้ใช้รับหนังสือ → เปลี่ยนเป็น completed และสร้าง Loan อัตโนมัติ (ไม่แตะ completed_at) */
    public function pickup(Request $request, Reservation $reservation)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'student') {
            abort(403);
        }

        if ($reservation->user_id !== $user->id) {
            abort(403);
        }

        if ($reservation->status !== 'ready') {
            return back()->with('error', 'รับหนังสือได้เฉพาะรายการที่พร้อมรับเท่านั้น');
        }

        // กันหมดสิทธิ์รับ
        if ($reservation->expired_at && now()->greaterThan($reservation->expired_at)) {
            return back()->with('error', 'หมดสิทธิ์รับหนังสือแล้ว กรุณาจองใหม่');
        }

        // กันเคสมีการยืมเล่มนี้ค้างอยู่
        $hasOpenLoan = Loan::where('user_id', $user->id)
            ->where('book_id', $reservation->book_id)
            ->whereIn('status', ['borrowed', 'overdue'])
            ->exists();
        if ($hasOpenLoan) {
            return back()->with('error', 'คุณมียืมหนังสือเล่มนี้ค้างอยู่แล้ว');
        }

        try {
            DB::transaction(function () use ($reservation, $user) {
                // สร้างรายการยืม
                Loan::create([
                    'user_id'     => $user->id,
                    'book_id'     => $reservation->book_id,
                    'status'      => 'borrowed',
                    'borrowed_at' => now(),
                    'due_at'      => now()->addDays(7),
                    'fine_amount' => 0.00,
                ]);

                // ปิดการจอง (ไม่อัปเดต completed_at)
                $reservation->update(['status' => 'completed']);
            });

            return back()->with('ok', 'รับหนังสือเรียบร้อย! เพิ่มรายการยืมสำเร็จ');
        } catch (\Throwable $e) {
            $msg = app()->isLocal() ? $e->getMessage() : 'รับหนังสือไม่สำเร็จ กรุณาลองใหม่อีกครั้ง';
            return back()->with('error', $msg);
        }
    }
}
