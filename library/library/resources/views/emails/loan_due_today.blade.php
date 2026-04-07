<h3 style="color:#b22222;">📚 วันนี้ครบกำหนดคืนหนังสือแล้ว</h3>

<p>เรียนคุณ {{ $loan->user->name }}</p>

<p>
ตามที่ท่านได้ทำการยืมหนังสือจากห้องสมุด  
ขอแจ้งให้ทราบว่า <b>วันนี้เป็นวันครบกำหนดคืนหนังสือ</b> ตามรายละเอียดดังนี้:
</p>

<table style="border-collapse: collapse; margin: 10px 0;">
  <tr>
    <td style="padding: 4px 10px;">📘 <b>ชื่อหนังสือ</b></td>
    <td style="padding: 4px 10px;">{{ $loan->book->title }}</td>
  </tr>
  <tr>
    <td style="padding: 4px 10px;">🆔 <b>รหัสการยืม</b></td>
    <td style="padding: 4px 10px;">{{ $loan->id }}</td>
  </tr>
  <tr>
    <td style="padding: 4px 10px;">📅 <b>วันที่ครบกำหนดคืน</b></td>
    <td style="padding: 4px 10px;">{{ $loan->due_at }}</td>
  </tr>
</table>

<p>
กรุณานำหนังสือมาคืน<b>ภายในวันนี้</b> เพื่อหลีกเลี่ยงค่าปรับตามระเบียบของห้องสมุด  
สถานที่คืน: <b>เคาน์เตอร์ห้องสมุด ชั้น 2</b>
</p>

<p>
หากท่านได้ทำการคืนหนังสือเรียบร้อยแล้ว  
สามารถละเว้นอีเมลฉบับนี้ได้โดยไม่ต้องดำเนินการเพิ่มเติม
</p>

<hr>

<p style="font-size: 0.9em; color: #555;">
ห้องสมุดสถาบันฯ ขอขอบคุณที่ใช้บริการอย่างต่อเนื่อง<br>
สอบถามข้อมูลเพิ่มเติมได้ที่เคาน์เตอร์ห้องสมุด หรืออีเมล  
<a href="mailto:library@yourdomain.ac.th">library@yourdomain.ac.th</a>
</p>
