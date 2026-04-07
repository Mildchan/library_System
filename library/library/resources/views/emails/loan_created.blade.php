<h3>เรียนคุณ {{ $loan->user->name }}</h3>

<p>
ระบบห้องสมุดได้บันทึกการยืมหนังสือของท่านเรียบร้อยแล้ว  
กรุณาตรวจสอบรายละเอียดการยืมดังต่อไปนี้
</p>

<table style="border-collapse: collapse; margin: 10px 0;">
  <tr>
    <td style="padding: 4px 10px;">📘 <b>ชื่อหนังสือ</b></td>
    <td style="padding: 4px 10px;">{{ $loan->book->title }}</td>
  </tr>
  <tr>
    <td style="padding: 4px 10px;">📅 <b>วันที่ยืม</b></td>
    <td style="padding: 4px 10px;">{{ $loan->borrowed_at }}</td>
  </tr>
  <tr>
    <td style="padding: 4px 10px;">⏰ <b>กำหนดคืน</b></td>
    <td style="padding: 4px 10px;">{{ $loan->due_at }}</td>
  </tr>
  <tr>
    <td style="padding: 4px 10px;">🆔 <b>รหัสการยืม</b></td>
    <td style="padding: 4px 10px;">{{ $loan->id }}</td>
  </tr>
</table>

<p>
โปรดแสดงอีเมลฉบับนี้ (หรือแจ้ง<b>รหัสการยืม {{ $loan->id }}</b>)
ให้แก่<b>บรรณารักษ์ประจำเคาน์เตอร์บริการ</b>  
เพื่อทำการยืนยันและรับหนังสือที่ท่านได้ทำรายการไว้
</p>

<p>
หากไม่มารับหนังสือภายในเวลาที่กำหนด ระบบจะถือว่าสละสิทธิ์การยืมโดยอัตโนมัติ  
และหากคืนหนังสือล่าช้า จะมีการคิดค่าปรับตามระเบียบของห้องสมุด
</p>

<hr>

<p style="font-size: 0.9em; color: #555;">
ห้องสมุดสถาบันฯ ขอขอบคุณที่ใช้บริการ<br>
สอบถามเพิ่มเติมได้ที่เคาน์เตอร์ห้องสมุด หรืออีเมล  
<a href="mailto:library@yourdomain.ac.th">library@yourdomain.ac.th</a>
</p>
