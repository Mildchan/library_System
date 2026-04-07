<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Reservation extends Model
{
    use HasFactory;

    public const STATUS_PENDING   = 'pending';
    public const STATUS_READY     = 'ready';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'user_id','book_id','queue_no','status',
        'reserved_at','ready_at','expired_at',
        'cancelled_at','completed_at',
    ];

    protected $casts = [
        'reserved_at' => 'datetime',
        'ready_at'    => 'datetime',
        'expired_at'  => 'datetime',
        'cancelled_at'=> 'datetime',
        'completed_at'=> 'datetime',
    ];

    public function user(){ return $this->belongsTo(User::class); }
    public function book(){ return $this->belongsTo(Book::class); }

    public function scopeForBook($q, int $bookId) { return $q->where('book_id', $bookId); }
    public function scopePending($q)              { return $q->where('status', self::STATUS_PENDING); }
    public function scopeReady($q)                { return $q->where('status', self::STATUS_READY); }
    public function scopeOrderForQueue($q)        { return $q->orderBy('queue_no')->orderBy('reserved_at'); }

    /** เลขคิวถัดไป */
    public static function nextQueueNo(int $bookId): int
    {
        $max = (int) static::forBook($bookId)->max('queue_no');
        return $max + 1;
    }

    /** ดันคิวถัดไปของเล่มให้ ready อัตโนมัติ */
    public static function promoteNextFor(int $bookId): ?self
    {
        return DB::transaction(function () use ($bookId) {
            $next = static::forBook($bookId)->pending()->orderForQueue()->lockForUpdate()->first();
            if (!$next) return null;

            $holdDays = (int) config('library.reservation_hold_days', 3);
            $next->update([
                'status'     => self::STATUS_READY,
                'ready_at'   => now(),
                'expired_at' => now()->addDays($holdDays),
            ]);
            return $next;
        }, 3);
    }
}
