
Laravel Library Email Module (v2 - matches your DB schema)

ตารางที่ใช้:
- loans:
    id, user_id, book_id, copy_no,
    borrowed_at (datetime),
    due_at (datetime),
    returned_at (datetime nullable),
    status enum('borrowed','returned','overdue'),
    fine_amount decimal(8,2)

- reservations:
    id, user_id, book_id, queue_no,
    status enum('pending','ready','cancelled','completed'),
    reserved_at, ready_at, expired_at

สมมติความสัมพันธ์ใน Model ของโปรเจกต์คุณ:
Loan:
  public function user() { return $this->belongsTo(User::class); }
  public function book() { return $this->belongsTo(Book::class); }

Reservation:
  public function user() { return $this->belongsTo(User::class); }
  public function book() { return $this->belongsTo(Book::class); }

Book:
  field อย่างน้อยมี title

User:
  field อย่างน้อยมี name, email

--------------------------------------------------------------------------------
อีเมลที่มีในแพ็กนี้
--------------------------------------------------------------------------------
1) LoanCreatedMail
   → ส่งทันทีตอนยืม (status: borrowed)
   เนื้อหา: หนังสืออะไร / วันยืม / วันครบ due_at / แจ้งกติกาปรับ

2) LoanReminderSoonMail
   → cron รายวัน: แจ้งก่อนครบกำหนด 1 วัน
   เงื่อนไข: loans.status='borrowed' และ due_at = พรุ่งนี้

3) LoanDueTodayMail
   → cron รายวัน: แจ้งในวันครบกำหนด
   เงื่อนไข: loans.status='borrowed' และ due_at = วันนี้

4) LoanOverdueMail
   → cron รายวัน: แจ้งว่าเกินกำหนดแล้ว
   เงื่อนไข: loans.status='borrowed' และ due_at < วันนี้
   แสดงจำนวนวันที่เกิน

5) LoanReturnedMail
   → ส่งทันทีตอนคืนเล่ม
   เนื้อหา: สรุปวันที่คืน, ส่งช้ากี่วัน, ค่าปรับ fine_amount

6) ReservationReadyMail
   → ส่งทันทีหลังจากมีการคืนเล่ม แล้วเจอคนที่จอง (reservations.status='pending')
   ระบบจะอัปเดตเป็น status='ready', เซ็ต ready_at=ตอนนี้, expired_at=ตอนนี้+1วัน
   แล้วส่งอีเมลบอก "มารับภายใน ..."

--------------------------------------------------------------------------------
Scheduler / Cron
--------------------------------------------------------------------------------
ไฟล์ app/Console/Commands/LoanEmailScheduler.php
คำสั่ง artisan:  php artisan library:loan-emails

สิ่งที่คำสั่งนี้ทำ:
- ส่งเมลใกล้ครบกำหนด (พรุ่งนี้)
- ส่งเมลครบกำหนดวันนี้
- ส่งเมลเกินกำหนด

ผูกใน schedule (ดูตัวอย่าง Kernel.php ในแพ็กนี้):
$schedule->command('library:loan-emails')->dailyAt('08:00');

จากนั้น เซิร์ฟเวอร์ตั้ง cron ให้รัน scheduler ของ Laravel ปกติ:
* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1

--------------------------------------------------------------------------------
การตั้งค่าเมล
--------------------------------------------------------------------------------
คัดลอกค่าจาก .env.example.mail ไปใส่ใน .env ของโปรเจกต์คุณ
