<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    // เปิดรับทั้ง year_published และ year (จะ map เป็น year_published ให้เอง)
    protected $fillable = [
        'title','subtitle','isbn','author','publisher',
        'year_published','year',   // << เพิ่ม year ไว้รองรับฟอร์ม/คอนโทรลเลอร์เดิม
        'category','language','summary','cover_path',
        'total_copies','available_copies','location','status'
    ];

    protected $casts = [
        'year_published'   => 'integer',
        'total_copies'     => 'integer',
        'available_copies' => 'integer',
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    // ค่าเริ่มต้นพื้นฐาน
    protected $attributes = [
        'status'           => 'available',
        'total_copies'     => 1,
        'available_copies' => 1,
    ];

    /** ---------- Mutator/Accessor: map 'year' <-> 'year_published' ---------- */
    public function getYearAttribute()
    {
        return $this->attributes['year_published'] ?? null;
    }
    public function setYearAttribute($value): void
    {
        $this->attributes['year_published'] = (int) $value;
    }

    /** ---------- Hooks ---------- */
    protected static function booted()
    {
        static::creating(function (self $book) {
            // ถ้าไม่ได้กำหนด available_copies ให้เท่ากับ total_copies อัตโนมัติ
            if (is_null($book->available_copies)) {
                $book->available_copies = (int) ($book->total_copies ?? 0);
            }
            // สถานะเริ่มต้น
            if (empty($book->status)) {
                $book->status = 'available';
            }
        });
    }

    /** ---------- Relationships ---------- */
    public function loans(){ return $this->hasMany(Loan::class); }
    public function reservations(){ return $this->hasMany(Reservation::class); }

    /** ---------- Scopes ---------- */
    public function scopeAvailable($q)
    {
        return $q->where('available_copies','>',0)
                 ->where('status','available');
    }

    // ค้นหาแบบง่าย (title/author/isbn/publisher/category)
    public function scopeSearch($q, ?string $term)
    {
        $term = trim((string) $term);
        if ($term === '') return $q;
        return $q->where(function ($w) use ($term) {
            $w->where('title','like',"%{$term}%")
              ->orWhere('author','like',"%{$term}%")
              ->orWhere('isbn','like',"%{$term}%")
              ->orWhere('publisher','like',"%{$term}%")
              ->orWhere('category','like',"%{$term}%");
        });
    }
}
