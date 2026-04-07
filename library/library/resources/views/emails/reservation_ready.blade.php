<h3 style="color:#1e90ff;">📗 หนังสือที่คุณจองไว้พร้อมรับแล้ว</h3>

<p>เรียนคุณ {{ $reservation->user->name }}</p>

<p>
ระบบห้องสมุดขอแจ้งให้ทราบว่า หนังสือที่คุณได้ทำการจองไว้  
ขณะนี้<b>พร้อมให้รับที่ห้องสมุดแล้ว</b> ตามรายละเอียดดังต่อไปนี้:
</p>

<table style="border-collapse: collapse; margin: 10px 0;">
  <tr>
    <td style="padding: 4px 10px;">📘 <b>ชื่อหนังสือ</b></td>
    <td style="padding: 4px 10px;">{{ $reservation->book->title }}</td>
  </tr>
  <tr>
    <td style="padding: 4px 10px;">📅 <b>วันที่สิ้นสุดการจอง</b></td>
    <td style="padding: 4px 10px;">{{ $reservation->expired_at }}</td>
  </tr>
  <tr>
    <td style="padding: 4px 10px;">📍 <b>สถานที่รับหนังสือ</b></td>
    <td style="padding: 4px 10px;">เคาน์เตอร์บริการ ห้องสมุด ชั้น 2</td>
  </tr>
</table>

<p>
กรุณามารับหนังสือ<b>ภายในวันที่ {{ $reservation->expired_at }}</b>  
หากเกินกำหนด ระบบจะ<b>ยกเลิกการจองโดยอัตโนมัติ</b>  
และสิทธิ์การยืมจะถูกส่งต่อให้ผู้จองถัดไปค่ะ
</p>

<p>
โปรดแสดงอีเมลฉบับนี้ต่อบรรณารักษ์เพื่อยืนยันการรับหนังสือ  
หรือแจ้งรหัสจองของคุณ: <b>{{ $reservation->id }}</b>
</p>

<hr>

<p style="font-size: 0.9em; color: #555;">
ห้องสมุดสถาบันฯ ขอขอบคุณที่ใช้บริการ<br>
สอบถามเพิ่มเติมได้ที่เคาน์เตอร์ห้องสมุด หรืออีเมล  
<a href="mailto:library@yourdomain.ac.th">library@yourdomain.ac.th</a>
</p>
