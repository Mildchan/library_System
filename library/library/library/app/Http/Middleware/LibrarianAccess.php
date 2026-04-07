<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class LibrarianAccess
{
    public function handle($request, Closure $next)
    {
        // ตรวจ role ของผู้ใช้
        if (Auth::check() && Auth::user()->role === 'librarian') {
            return $next($request);
        }

        abort(403, 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
    }
}
