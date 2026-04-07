<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminBookController extends Controller
{
    /** ===== แสดงรายการหนังสือทั้งหมด ===== */
    public function index(){
        $books = Book::latest()->paginate(20);
        return view('admin.books.index', compact('books'));
    }

    /** ===== ฟอร์มเพิ่มหนังสือใหม่ ===== */
    public function create(){
        return view('admin.books.create');
    }

    /** ===== บันทึกข้อมูลหนังสือใหม่ ===== */
    public function store(Request $r){
        $data = $r->validate([
            'title'            => 'required|string|max:255|unique:books,title',
            'isbn'             => 'nullable|string|max:50|unique:books,isbn',
            'author'           => 'required|string|max:255',
            'publisher'        => 'nullable|string|max:255',
            'year_published'   => 'nullable|integer|min:1900|max:' . date('Y'),
            'category'         => 'nullable|string|max:100',
            'language'         => 'nullable|string|max:50',
            'summary'          => 'nullable|string|max:2000',
            'total_copies'     => 'required|integer|min:1',
            'available_copies' => 'nullable|integer|min:0',
            'location'         => 'nullable|string|max:100',
            'status'           => 'nullable|in:available,borrowed',
        ]);

        if(!isset($data['available_copies'])) $data['available_copies'] = $data['total_copies'];
        $data['status'] = $data['status'] ?? 'available';

        Book::create($data);

        return redirect()->route('admin.books.index')
            ->with('success','เพิ่มข้อมูลหนังสือเรียบร้อยแล้ว');
    }

    /** ===== ฟอร์มแก้ไขหนังสือ ===== */
    public function edit(Book $book){
        return view('admin.books.edit', compact('book'));
    }

    /** ===== อัปเดตข้อมูลหนังสือ ===== */
    public function update(Request $r, Book $book){
        $data = $r->validate([
            'title'            => ['required','string','max:255',Rule::unique('books','title')->ignore($book->id)],
            'isbn'             => ['nullable','string','max:50',Rule::unique('books','isbn')->ignore($book->id)],
            'author'           => 'required|string|max:255',
            'publisher'        => 'nullable|string|max:255',
            'year_published'   => 'nullable|integer|min:1900|max:' . date('Y'),
            'category'         => 'nullable|string|max:100',
            'language'         => 'nullable|string|max:50',
            'summary'          => 'nullable|string|max:2000',
            'total_copies'     => 'required|integer|min:1',
            'available_copies' => 'nullable|integer|min:0',
            'location'         => 'nullable|string|max:100',
            'status'           => 'nullable|in:available,borrowed',
        ]);

        if (($data['available_copies'] ?? 0) > $data['total_copies']) {
            return back()->withErrors(['available_copies' => 'จำนวนที่เหลือห้ามมากกว่าจำนวนรวม']);
        }

        $book->update($data);

        return redirect()->route('admin.books.index')
            ->with('success','แก้ไขข้อมูลหนังสือเรียบร้อยแล้ว');
    }

    /** ===== ลบข้อมูลหนังสือ ===== */
    public function destroy(Book $book){
        $book->delete();
        return redirect()->route('admin.books.index')
            ->with('success','ลบข้อมูลหนังสือเรียบร้อยแล้ว');
    }
}
