<h3 style="color:#b22222;">📕 หนังสือเกินกำหนดคืน</h3>

<p>เรียนคุณ {{ $loan->user->name }}</p>

<p>
ตามที่ท่านได้ทำการยืมหนังสือจากห้องสมุด  
ขอแจ้งให้ทราบว่า <b>หนังสือดังกล่าวได้เกินกำหนดคืนแล้ว</b> ตามรายละเอียดต่อไปนี้:
</p>

<table style="border-collapse: collapse; margin: 10px 0;">
  <tr>
    <td style="padding: 4px 10px;">📘 <b>ชื่อหนังสือ</b></td>
    <td style="padding: 4px 10px;">{{ $loan->book->title }}</td>
  </tr>
  <tr>
    <td style="padding: 4px 10px;">📅 <b>กำหนดคืนเดิม</b></td>
    <td style="padding: 4px 10px;">{{ $loan->due_at }}</td>
  </tr>
  <tr>
    <td style="padding: 4px 10px;">⏰ <b>จำนวนวันที่เกินกำหนด</b></td>
    <td style="padding: 4px 10px;">{{ $daysLate }} วัน</td>
  </tr>
</table>

<p>
กรุณานำหนังสือมาคืน<b>โดยด่วน</b>ที่เคาน์เตอร์ห้องสมุด ชั้น 2  
เพื่อหลีกเลี่ยงค่าปรับเพิ่มเติม และเพื่อให้ผู้อื่นสามารถใช้บริการหนังสือเล่มนี้ได้ต่อไป
</p>

<p>
หากท่านได้ทำการคืนหนังสือแล้ว กรุณา<b>ละเว้นอีเมลฉบับนี้</b>ได้เลยค่ะ  
แต่หากยังไม่ได้คืน กรุณาดำเนินการภายในวันทำการถัดไป
</p>

<hr>

<p style="font-size: 0.9em; color: #555;">
ห้องสมุดสถาบันฯ ขอขอบคุณที่ให้ความร่วมมือ<br>
สอบถามเพิ่มเติมได้ที่เคาน์เตอร์ห้องสมุด หรืออีเมล  
<a href="mailto:library@yourdomain.ac.th">library@yourdomain.ac.th</a>
</p>
