<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class BookManageController extends Controller
{
    /** รายชื่อหนังสือ + ค้นหา + เรียงลำดับ */
    public function index(Request $request)
    {
        $q     = trim((string) $request->query('q', ''));
        $sort  = $request->query('sort', 'id');
        $order = strtolower($request->query('order', 'desc'));

        $sortable = ['id','title','author','isbn','year'];
        if (!in_array($sort, $sortable, true)) $sort = 'id';
        if (!in_array($order, ['asc','desc'], true)) $order = 'desc';

        // map 'year' -> คอลัมน์จริงใน DB
        $columnMap = ['year' => 'year_published'];
        $sortCol   = $columnMap[$sort] ?? $sort;

        // term ค้นหา ISBN แบบ normalize (ตัดขีด/ช่องว่าง)
        $qIsbn = strtoupper(preg_replace('/[^0-9X]/', '', $q));

        $books = Book::query()
            ->when($q !== '', function ($qr) use ($q, $qIsbn) {
                $qr->where(function ($w) use ($q, $qIsbn) {
                    $w->where('title','like',"%{$q}%")
                      ->orWhere('author','like',"%{$q}%")
                      ->orWhere('isbn','like',"%{$q}%");
                    if ($qIsbn !== '') $w->orWhere('isbn','like',"%{$qIsbn}%");
                });
            })
            ->orderBy($sortCol, $order)
            ->paginate(10)
            ->withQueryString();

        return view('librarian.books.index', compact('books','q','sort','order'));
    }

    public function create()
    {
        return view('librarian.books.create');
    }

    /** เพิ่มหนังสือใหม่ */
    public function store(Request $request)
    {
        // normalize ISBN (ตัดขีด/ช่องว่าง, เหลือเลขกับ X, ตัวใหญ่)
        $request->merge(['isbn' => $this->normalizeIsbn($request->input('isbn'))]);

        $validated = $request->validate([
            'title'  => ['required','string','max:255'],
            'author' => ['required','string','max:255'],
            'isbn'   => [
                'required','string','max:30',
                function ($attribute, $value, $fail) {
                    if (!$this->isValidIsbn($value)) {
                        $fail('หมายเลข ISBN ไม่ถูกต้องตามมาตรฐาน (รองรับ ISBN-10/ISBN-13)');
                    }
                },
                Rule::unique('books','isbn'),
            ],
            // ฟอร์มส่ง year แต่ DB ใช้ year_published -> map ใน Model (ดูไฟล์ Book)
            'year'   => ['required','digits:4'],
        ]);

        try {
            Book::create($validated);
            return redirect()->route('librarian.books.index')->with('ok','หนังสือถูกเพิ่มเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            Log::error('Create book failed', ['error'=>$e->getMessage()]);
            return back()->withInput()->with('error', app()->isLocal() ? $e->getMessage() : 'เพิ่มข้อมูลไม่สำเร็จ กรุณาลองอีกครั้ง');
        }
    }

    public function edit(Book $book)
    {
        return view('librarian.books.edit', compact('book'));
    }

    /** อัปเดตข้อมูล */
    public function update(Request $request, Book $book)
    {
        $request->merge(['isbn' => $this->normalizeIsbn($request->input('isbn'))]);

        $validated = $request->validate([
            'title'  => ['required','string','max:255'],
            'author' => ['required','string','max:255'],
            'isbn'   => [
                'required','string','max:30',
                function ($attribute, $value, $fail) {
                    if (!$this->isValidIsbn($value)) {
                        $fail('หมายเลข ISBN ไม่ถูกต้อง');
                    }
                },
                Rule::unique('books','isbn')->ignore($book->id),
            ],
            'year'   => ['required','digits:4'],
        ]);

        try {
            $book->update($validated);
            return redirect()->route('librarian.books.index')->with('ok','บันทึกการเปลี่ยนแปลงเรียบร้อย');
        } catch (\Throwable $e) {
            Log::error('Update book failed', ['book_id'=>$book->id,'error'=>$e->getMessage()]);
            return back()->withInput()->with('error', app()->isLocal() ? $e->getMessage() : 'อัปเดตไม่สำเร็จ กรุณาลองใหม่อีกครั้ง');
        }
    }

    /** ลบหนังสือ */
    public function destroy(Book $book)
    {
        try {
            $book->delete();
            return redirect()->route('librarian.books.index')->with('ok','ลบหนังสือเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            Log::warning('Delete book failed', ['book_id'=>$book->id,'error'=>$e->getMessage()]);
            return redirect()->route('librarian.books.index')->with('error','ลบไม่ได้ หนังสือเล่มนี้อาจถูกอ้างอิงในรายการยืมหรือจอง');
        }
    }

    /**
     * ✅ ปรับจำนวนเล่ม (ทั้ง total_copies และ available_copies) ครั้งละ 1
     * route แนะนำ: POST /librarian/books/{book}/adjust  ->  name: librarian.books.adjust
     * ฟอร์มต้องส่ง: field=total|available, op=add|sub
     */
    public function adjustQuantity(Request $request, Book $book)
    {
        $data = $request->validate([
            'field' => ['required', Rule::in(['total', 'available'])],
            'op'    => ['required', Rule::in(['add', 'sub'])],
        ]);

        try {
            DB::transaction(function () use ($book, $data) {
                /** @var Book $row */
                $row = Book::whereKey($book->id)->lockForUpdate()->firstOrFail();

                $total = (int) $row->total_copies;
                $avail = (int) $row->available_copies;

                if ($data['field'] === 'total') {
                    if ($data['op'] === 'add') {
                        $row->increment('total_copies', 1);     // เพิ่มจำนวนทั้งหมด
                        // หมายเหตุ: ไม่เพิ่ม available อัตโนมัติเพื่อให้ควบคุมได้ละเอียด
                    } else { // sub
                        if (($total - 1) < $avail) {
                            throw new \Exception('ลดจำนวนทั้งหมดไม่ได้ เพราะจำนวนว่างจะมากกว่าจำนวนทั้งหมด');
                        }
                        if ($total <= 0) {
                            throw new \Exception('ลดจำนวนทั้งหมดไม่ได้แล้ว');
                        }
                        $row->decrement('total_copies', 1);
                    }
                } else { // field = available
                    if ($data['op'] === 'add') {
                        if (($avail + 1) > $total) {
                            throw new \Exception('จำนวนว่างต้องไม่เกินจำนวนทั้งหมด');
                        }
                        $row->increment('available_copies', 1);
                    } else { // sub
                        if ($avail <= 0) {
                            throw new \Exception('จำนวนว่างขั้นต่ำคือ 0');
                        }
                        $row->decrement('available_copies', 1);
                    }
                }
            });

            return back()->with('ok', 'ปรับจำนวนเรียบร้อย');
        } catch (\Throwable $e) {
            Log::warning('Adjust quantity failed', [
                'book_id' => $book->id,
                'data'    => $data,
                'error'   => $e->getMessage(),
            ]);
            return back()->with('error', $e->getMessage());
        }
    }

    /* ================== Helpers ================== */

    /** ตัดทุกอย่างให้เหลือเฉพาะตัวเลขกับ X และทำเป็นตัวใหญ่ */
    private function normalizeIsbn(?string $value): string
    {
        return strtoupper(preg_replace('/[^0-9X]/', '', (string)$value));
    }

    /** ตรวจมาตรฐาน ISBN-10/ISBN-13 (checksum) */
    private function isValidIsbn(string $s): bool
    {
        // ISBN-10: d1..d9 เป็นเลข; d10 เป็นเลขหรือ X; checksum mod 11 = 0
        if (strlen($s) === 10 && preg_match('/^\d{9}[\dX]$/', $s)) {
            $sum = 0;
            for ($i = 0; $i < 9; $i++) $sum += (10 - $i) * intval($s[$i]);
            $check = ($s[9] === 'X') ? 10 : intval($s[9]);
            $sum += $check;
            return $sum % 11 === 0;
        }

        // ISBN-13: ต้องขึ้นต้น 978/979 และผ่าน EAN-13 checksum
        if (strlen($s) === 13 && preg_match('/^97[89]\d{10}$/', $s)) {
            $sum = 0;
            for ($i = 0; $i < 12; $i++) {
                $d = intval($s[$i]);
                $sum += ($i % 2 === 0) ? $d : 3 * $d;
            }
            $check = (10 - ($sum % 10)) % 10;
            return $check === intval($s[12]);
        }

        return false;
    }
}
