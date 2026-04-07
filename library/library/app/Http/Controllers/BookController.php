<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    /** ===== แสดงรายการหนังสือทั้งหมด (พร้อมค้นหา) ===== */
    public function index(Request $request)
    {
        $query = Book::query();

        // ✅ ถ้ามีคำค้นหา
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'LIKE', "%{$q}%")
                    ->orWhere('author', 'LIKE', "%{$q}%")
                    ->orWhere('category', 'LIKE', "%{$q}%");
            });
        }

        $books = $query->orderBy('id', 'desc')->paginate(12);
        $books->appends(['q' => $request->q]); // คงคำค้นใน pagination

        // นับจำนวนผลลัพธ์
        $total = $books->total();
        $keyword = $request->q;

        return view('books.index', compact('books', 'total', 'keyword'));
    }

    /** ===== แสดงรายละเอียดหนังสือ ===== */
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }
}
