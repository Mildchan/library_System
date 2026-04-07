<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\AdminBookController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\Librarian\LibrarianDashboardController;
use App\Http\Controllers\Librarian\BookManageController;

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/
Route::get('/', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

/*
|--------------------------------------------------------------------------
| Auth-protected pages
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /** ===== Students / Users ===== */
    Route::post('/loans/{book}/borrow', [LoanController::class, 'borrow'])->name('loans.borrow');
    Route::post('/loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');
    Route::get('/me/loans', [LoanController::class, 'myLoans'])->name('loans.mine');

    Route::post('/reservations/{book}', [ReservationController::class, 'store'])->name('reservations.store');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'cancel'])->name('reservations.cancel');

    // รับหนังสือ (จากหน้าของผู้ใช้)
    Route::post('/reservations/{reservation}/pickup', [ReservationController::class, 'pickup'])
        ->name('reservations.pickup');

    Route::get('/me/reservations', function () {
        $user = auth()->user();
        $reservations = \App\Models\Reservation::with('book')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12);
        return view('reservations.mine', compact('reservations'));
    })->name('reservations.mine');

    Route::get('/me/fines', [FineController::class, 'myFines'])->name('fines.mine');

    /*
    |--------------------------------------------------------------------------
    | Admin routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->middleware('can:access-admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        Route::resource('/books', AdminBookController::class)->names('admin.books');
        Route::resource('/users', UserController::class)->names('admin.users');

        // รายงาน (หน้าแสดง + ส่งออก PDF)
        Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports');

        // Export PDF (mPDF)
        Route::get('/reports/export/pdf', [ReportController::class, 'exportLoansPdfMpdf'])
            ->name('admin.reports.export.pdf');

        Route::get('/fines', [FineController::class, 'indexAdmin'])->name('admin.fines');

        // รายการจอง (มุมมองผู้ดูแล)
        Route::get('/reservations', [ReservationController::class, 'adminIndex'])->name('admin.reservations');
    });

    /*
    |--------------------------------------------------------------------------
    | Librarian routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('librarian')->group(function () {
        Route::get('/dashboard', [LibrarianDashboardController::class, 'index'])->name('librarian.dashboard');

        // จัดการหนังสือ (ลิสต์/สร้าง/แก้ไข/ลบ)
        Route::resource('/books', BookManageController::class)->names('librarian.books');

        // ปรับจำนวนเล่ม (+/−)
        Route::post('/books/{book}/adjust', [BookManageController::class, 'adjustQuantity'])
            ->name('librarian.books.adjust');

        // ยืม-คืน (มุมมองรวมของบรรณารักษ์)
        Route::get('/loans', [LoanController::class, 'index'])->name('librarian.loans');

        // รายการจอง + อนุมัติคิว
        Route::get('/reservations', [ReservationController::class, 'index'])->name('librarian.reservations');
        Route::post('/reservations/{reservation}/approve', [ReservationController::class, 'approve'])
            ->name('librarian.reservations.approve');

        Route::get('/fines', [FineController::class, 'index'])->name('librarian.fines');
    });
});

/*
|--------------------------------------------------------------------------
| Dashboard redirect
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', fn () => redirect()->route('books.index'))
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authentication (login/logout)
|--------------------------------------------------------------------------
*/
if (file_exists(base_path('routes/auth.php'))) {
    require __DIR__ . '/auth.php';
} else {
    Route::view('/login', 'auth.login')->name('login')->middleware('guest');
    Route::post('/login', function (Request $r) {
        $cred = $r->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($cred, $r->boolean('remember'))) {
            $r->session()->regenerate();

            $role = Auth::user()->role;
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard')->with('ok', 'ยินดีต้อนรับผู้ดูแลระบบ');
            } elseif ($role === 'librarian') {
                return redirect()->route('librarian.dashboard')->with('ok', 'ยินดีต้อนรับบรรณารักษ์');
            }
            return redirect()->route('books.index')->with('ok', 'เข้าสู่ระบบสำเร็จ');
        }

        return back()
            ->withErrors(['email' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง'])
            ->onlyInput('email');
    })->middleware('guest');

    Route::post('/logout', function (Request $r) {
        if (Auth::check()) {
            Auth::logout();
            $r->session()->invalidate();
            $r->session()->regenerateToken();
        }
        return redirect('/')->with('ok', 'ออกจากระบบสำเร็จ');
    })->name('logout');
}

