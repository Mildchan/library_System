<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'loan_id',
        'amount',
        'status',
        'paid_at',
    ];

    // ✅ แนะนำให้ใช้ casts แทน dates (ตามมาตรฐาน Laravel 9+)
    protected $casts = [
        'paid_at' => 'datetime',
    ];

    /** ความสัมพันธ์กับตารางอื่น */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}

