<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'copy_no',
        'borrowed_at',
        'due_at',
        'returned_at',
        'status',
        'fine_amount',
    ];

    // แปลงเป็น Carbon/ตัวเลข ให้เรียก ->format() ได้ และเงินเป็นทศนิยม 2 ตำแหน่ง
    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_at'      => 'datetime',
        'returned_at' => 'datetime',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
        'fine_amount' => 'decimal:2',
    ];

    // ค่าสถานะเริ่มต้น
    protected $attributes = [
        'status' => 'borrowed',
    ];

    // ลด N+1 query เวลาเรียกใช้งาน
    protected $with = ['book','user'];

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ค่าปรับของการยืมรายการนี้ (ถ้ามี)
    public function fine()
    {
        return $this->hasOne(Fine::class, 'loan_id');
    }
}
