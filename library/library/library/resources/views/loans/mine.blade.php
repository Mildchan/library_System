@extends('layouts.app')

@section('content')
<div class="container page-container">
  <h3 class="page-title">หนังสือที่ฉันยืม <span>(My Loans)</span></h3>

  @php use Illuminate\Support\Carbon; @endphp

  @if($loans->count() == 0)
    <div class="alert alert-info text-center">ยังไม่มีประวัติการยืม</div>
  @endif

  <div class="row g-4">
    @foreach($loans as $loan)
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="fw-semibold text-primary">{{ $loan->book->title }}</h5>
              <p class="text-muted small mb-1">ผู้แต่ง: {{ $loan->book->author ?? '-' }}</p>

              {{-- ใช้ Carbon::parse รองรับทั้งสตริงและ Carbon + กัน null --}}
              <p class="text-muted small mb-1">
                ยืมเมื่อ:
                {{ $loan->borrowed_at ? Carbon::parse($loan->borrowed_at)->format('d/m/Y') : '-' }}
              </p>
              <p class="text-muted small mb-3">
                กำหนดคืน:
                {{ $loan->due_at ? Carbon::parse($loan->due_at)->format('d/m/Y') : '-' }}
              </p>

              {{-- แสดงสถานะ --}}
              @if($loan->status === 'borrowed')
                <span class="badge bg-warning text-dark">กำลังยืม</span>
              @elseif($loan->status === 'returned')
                <span class="badge bg-success">คืนแล้ว</span>
              @elseif($loan->status === 'overdue')
                <span class="badge bg-danger">เกินกำหนด</span>
              @endif
            </div>

            {{-- ปุ่มคืนหนังสือ --}}
            @if(in_array($loan->status, ['borrowed','overdue']))
              <form method="POST" action="{{ route('loans.return', $loan->id) }}" class="mt-3 return-form">
                @csrf
                <button type="submit" class="btn btn-outline-primary custom-btn w-100">
                  คืนหนังสือ
                </button>
              </form>
            @endif
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $loans->links() }}
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  // ===== Confirm Return =====
  document.querySelectorAll('.return-form').forEach(form => {
    form.addEventListener('submit', e => {
      e.preventDefault();
      Swal.fire({
        title: 'ยืนยันการคืนหนังสือ?',
        text: 'ระบบจะอัปเดตสถานะเป็นคืนแล้ว',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'คืนเลย',
        cancelButtonText: 'ยกเลิก',
        confirmButtonColor: '#0040a0',
        cancelButtonColor: '#cc0000'
      }).then(result => { if(result.isConfirmed) form.submit(); });
    });
  });

  // ===== Popup หลัง redirect =====
  @if(session('ok'))
    Swal.fire({ icon:'success', title:'สำเร็จ', text:'{{ session('ok') }}', showConfirmButton:false, timer:1800 });
  @endif
  @if(session('error'))
    Swal.fire({ icon:'error', title:'เกิดข้อผิดพลาด', text:'{{ session('error') }}', confirmButtonColor:'#cc0000' });
  @endif
});
</script>

{{-- ปุ่มสไตล์ตรงกับทุกหน้า --}}
<style>
  .custom-btn {
    min-width: 220px;
    height: 44px;
    font-weight: 500;
    border-width: 1.8px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all .25s ease;
  }
  .btn-outline-primary.custom-btn {
    color: #0040a0;
    border-color: #0040a0;
  }
  .btn-outline-primary.custom-btn:hover {
    background-color: #0040a0 !important;
    color: #fff !important;
  }
</style>
@endsection
