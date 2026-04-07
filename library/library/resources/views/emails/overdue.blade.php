<!doctype html>
<html lang="th">
<body style="font-family:sans-serif;line-height:1.5;color:#222;">
  <h2>แจ้งเตือน: เกินกำหนดคืนหนังสือ</h2>

  <p>สวัสดี {{ $loan->user->name ?? 'ผู้ใช้' }},</p>

  <p>
    หนังสือ: <strong>{{ $loan->book->title ?? '-' }}</strong><br>
    กำหนดคืนเดิม: {{ optional($loan->due_at)->format('d/m/Y') }}
  </p>

  <p>
    ตอนนี้เลยกำหนดคืนแล้ว ⚠<br>
    กรุณานำหนังสือมาคืนโดยด่วน เพื่อไม่ให้ค่าปรับเพิ่มขึ้นเรื่อย ๆ
  </p>

  <p style="margin-top:24px;">ห้องสมุด</p>
</body>
</html>
