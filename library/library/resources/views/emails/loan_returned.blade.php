<h3 style="color:#228b22;">✅ สรุปการคืนหนังสือ</h3>

<p>เรียนคุณ {{ $loan->user->name }}</p>

<p>
ทางห้องสมุดขอแจ้งผลการคืนหนังสือของท่าน ซึ่งได้ดำเนินการบันทึกในระบบเรียบร้อยแล้ว  
รายละเอียดดังต่อไปนี้:
</p>

<table style="border-collapse: collapse; margin: 10px 0;">
  <tr>
    <td style="padding: 4px 10px;">📘 <b>ชื่อหนังสือ</b></td>
    <td style="padding: 4px 10px;">{{ $loan->book->title }}</td>
  </tr>
  <tr>
    <td style="padding: 4px 10px;">📅 <b>วันที่คืน</b></td>
    <td style="padding: 4px 10px;">{{ $loan->returned_at }}</td>
  </tr>
</table>

@if($lateDays > 0)
  <p style="color:#b22222;">
    ⏰ ส่งคืนช้ากว่ากำหนด <b>{{ $lateDays }} วัน</b><br>
    💰 ค่าปรับรวมทั้งหมด: <b>{{ number_format($loan->fine_amount, 2) }} บาท</b>
  </p>
  <p>
    กรุณาชำระค่าปรับได้ที่<b>เคาน์เตอร์ห้องสมุด ชั้น 2</b> ภายในวันทำการถัดไป  
    หรือสอบถามเพิ่มเติมกับเจ้าหน้าที่ห้องสมุดได้โดยตรงค่ะ
  </p>
@else
  <p style="color:#228b22;">
    🎉 คุณคืนหนังสือภายในกำหนดเรียบร้อยแล้ว ไม่มีค่าปรับค่ะ  
    ขอบพระคุณที่ให้ความร่วมมือในการใช้บริการห้องสมุดอย่างเป็นระเบียบ
  </p>
@endif

<hr>

<p style="font-size: 0.9em; color: #555;">
ห้องสมุดสถาบันฯ ขอขอบคุณที่ใช้บริการ<br>
สอบถามเพิ่มเติมได้ที่เคาน์เตอร์ห้องสมุด หรืออีเมล  
<a href="mailto:library@yourdomain.ac.th">library@yourdomain.ac.th</a>
</p>
