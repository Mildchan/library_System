<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fine;
use App\Models\User;
use App\Models\Loan;

class FineController extends Controller
{
    /** ✅ หน้า fines สำหรับ Librarian */
    public function index()
    {
        $fines = Fine::with(['user', 'loan.book'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('librarian.fines.index', compact('fines'));
    }

    /** ✅ หน้า fines สำหรับ Admin */
    public function indexAdmin()
    {
        $fines = Fine::with(['user', 'loan.book'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.fines.index', compact('fines'));
    }

    /** ✅ หน้า fines ของนักศึกษาแต่ละคน */
    public function myFines(Request $request)
    {
        $user = $request->user();
        $fines = Fine::where('user_id', $user->id)
            ->with(['loan.book'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('fines.mine', compact('fines'));
    }
}
