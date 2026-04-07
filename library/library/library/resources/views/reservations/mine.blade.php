@extends('layouts.app')

@section('content')
<div class="container page-container">
  <h3 class="page-title">การจองของฉัน <span>(My Reservations)</span></h3>

  {{-- แถบแจ้งเตือนเมื่อมีรายการที่พร้อมรับ --}}
  @isset($readyCount)
    @if($readyCount > 0)
      <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
        <span class="fw-bold">พร้อมรับแล้ว!</span>
        <span>คุณมีรายการจองที่ได้รับการอนุมัติจำนวน <b>{{ $readyCount }}</b> รายการ</span>
        @if(!empty($nearestExpire))
          <span class="ms-auto small text-muted">
            *รับภายใน: <b>{{ \Illuminate\Support\Carbon::parse($nearestExpire)->format('d/m/Y H:i') }}</b>
          </span>
        @endif
      </div>
    @endif
  @endisset

  @php use Illuminate\Support\Carbon; @endphp

  @if($reservations->isEmpty())
    <div class="alert alert-info text-center">ยังไม่มีการจองหนังสือ</div>
  @else
    <div class="row g-4">
      @foreach($reservations as $res)
        @php
          $reservedAt = $res->reserved_at ? Carbon::parse($res->reserved_at)->format('d/m/Y H:i') : '-';
          $readyAt    = $res->ready_at    ? Carbon::parse($res->ready_at)->format('d/m/Y H:i')    : null;
          $expiredAt  = $res->expired_at  ? Carbon::parse($res->expired_at)->format('d/m/Y H:i')  : null;

          $isReady     = $res->status === 'ready';
          $isCancelled = $res->status === 'cancelled';
          $isCompleted = $res->status === 'completed';
        @endphp

        <div class="col-md-3">
          <div class="card p-3 shadow-sm h-100 border-0 d-flex {{ $isReady ? 'border border-success' : '' }}">
            <div class="flex-grow-1">
              <h5 class="fw-semibold text-primary">{{ $res->book->title ?? '-' }}</h5>
              <p class="text-muted small mb-1">{{ $res->book->author ?? '-' }}</p>

              <p class="small mb-1">คิวที่: <b>{{ $res->queue_no }}</b></p>
              <p class="small mb-1">จองเมื่อ: <b>{{ $reservedAt }}</b></p>

              @if($isReady)
                <p class="small mb-1">พร้อมรับตั้งแต่: <b>{{ $readyAt ?? '-' }}</b></p>
                <p class="small mb-2">หมดสิทธิ์รับ: <b>{{ $expiredAt ?? '-' }}</b></p>
              @else
                <p class="small mb-2">&nbsp;</p>
              @endif

              {{-- ป้ายสถานะ --}}
              <p class="small mb-2">
                สถานะ:
                @if($res->status === 'pending')
                  <span class="badge bg-warning text-dark">รอคิว</span>
                @elseif($isReady)
                  <span class="badge bg-success">พร้อมรับแล้ว</span>
                @elseif($isCancelled)
                  <span class="badge bg-secondary">ยกเลิกแล้ว</span>
                @elseif($isCompleted)
                  <span class="badge bg-primary">เสร็จสิ้น</span>
                @else
                  <span class="badge bg-light text-dark">{{ $res->status }}</span>
                @endif
              </p>
            </div>

            {{-- ปุ่มยกเลิก (เฉพาะสถานะที่ยกเลิกได้) --}}
            @if(in_array($res->status, ['pending','ready']))
              <form method="POST" action="{{ route('reservations.cancel', $res->id) }}" class="mt-auto cancel-form">
                @csrf
                @method('DELETE')
                {{-- ✅ ปุ่ม type="button" เพื่อไม่ให้ submit ก่อนยืนยัน --}}
                <button type="button" class="btn btn-outline-danger custom-btn w-100 btn-cancel">
                  ยกเลิกการจอง
                </button>
              </form>
            @endif
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
      {{ $reservations->links() }}
    </div>
  @endif
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// ✅ ใช้ event delegation รองรับ DOM เปลี่ยนแปลง/โหลดซ้ำ
document.addEventListener('click', (e) => {
  const btn = e.target.closest('.btn-cancel');
  if (!btn) return;

  const form = btn.closest('form');
  if (!form) return;

  Swal.fire({
    title: 'ยืนยันการยกเลิก?',
    text: 'ต้องการยกเลิกการจองนี้หรือไม่',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'ยืนยัน',
    cancelButtonText: 'ไม่',
    confirmButtonColor: '#dc3545',
    cancelButtonColor: '#6c757d'
  }).then(result => {
    if (result.isConfirmed) {
      btn.disabled = true; // กันกดซ้ำ
      form.submit();
    }
  });
});

// ✅ แจ้งผลหลัง redirect (จาก session)
@if(session('ok'))
  Swal.fire({ icon:'success', title:'สำเร็จ!', text:'{{ session('ok') }}', timer:1600, showConfirmButton:false });
@elseif(session('error'))
  Swal.fire({ icon:'error', title:'ผิดพลาด!', text:'{{ session('error') }}' });
@endif
</script>

<style>
  .custom-btn{
    min-width:220px; height:44px; font-weight:500;
    border-width:1.8px; border-radius:10px; transition:all .25s ease;
  }
  .btn-outline-danger.custom-btn{ color:#cc0000; border-color:#cc0000; }
  .btn-outline-danger.custom-btn:hover{ background:#cc0000 !important; color:#fff !important; }
</style>
@endsection
