@extends('layouts.app')

@section('content')
<div class="container page-container">
  <h3 class="page-title">ค่าปรับของฉัน <span>(My Fines)</span></h3>

  <div class="card shadow-sm border-0 p-3">
    <table class="table table-striped align-middle mb-0">
      <thead class="table-header text-center">
        <tr>
          <th>#</th>
          <th>ชื่อหนังสือ</th>
          <th>จำนวนเงิน (บาท)</th>
          <th>สถานะ</th>
          <th>ดำเนินการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($fines as $f)
          <tr class="text-center">
            <td>{{ $f->id }}</td>
            <td>{{ $f->loan->book->title ?? '-' }}</td>
            <td>{{ $f->amount }}</td>
            <td>
              @if($f->status == 'paid')
                <span class="badge bg-success">ชำระแล้ว</span>
              @else
                <span class="badge bg-danger">ค้างชำระ</span>
              @endif
            </td>
            <td>
              @if($f->status == 'unpaid')
                <form method="POST" action="{{ route('fines.pay', $f->id) }}" class="d-inline pay-form">
                  @csrf
                  <button type="button" class="btn btn-outline-primary btn-sm custom-btn-pay">
                    ชำระ
                  </button>
                </form>
              @else
                <span class="text-muted small">-</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center text-muted">ไม่มีข้อมูลค่าปรับ</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $fines->links() }}
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', ()=>{
  document.querySelectorAll('.btn-outline-primary').forEach(btn=>{
    btn.addEventListener('click', e=>{
      e.preventDefault();
      const form = btn.closest('form');
      Swal.fire({
        title: 'ยืนยันการชำระ?',
        text: 'ระบบจะเปลี่ยนสถานะเป็น “ชำระแล้ว”',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0040a0',
        cancelButtonColor: '#cc0000',
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ยกเลิก'
      }).then(result=>{
        if(result.isConfirmed) form.submit();
      });
    });
  });

  @if(session('ok'))
    Swal.fire({ icon:'success', title:'สำเร็จ', text:'{{ session('ok') }}', timer:1800, showConfirmButton:false });
  @endif
  @if(session('error'))
    Swal.fire({ icon:'error', title:'เกิดข้อผิดพลาด', text:'{{ session('error') }}', confirmButtonColor:'#cc0000' });
  @endif
});
</script>

<style>
  /* ===== สีหัวตาราง ===== */
  .table-header {
    background-color: #0040a0 !important;
    color: #fff !important;
  }

  /* ===== ปุ่มชำระ ===== */
  .custom-btn-pay {
    min-width: 90px;
    font-weight: 500;
    border-width: 1.8px;
    border-radius: 8px;
    transition: all .25s ease-in-out;
  }
  .custom-btn-pay:hover {
    background-color: #0040a0 !important;
    color: #fff !important;
  }
</style>
@endsection




