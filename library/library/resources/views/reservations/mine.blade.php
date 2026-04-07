@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-light: #0073e6;
    --tni-gray: #6b7280;
    --tni-bg: #f6f8fb;
    --tni-red: #d32f2f;
    --tni-green: #2e7d32;
  }

  body { background: var(--tni-bg); }

  /* ===== HERO HEADER ===== */
  .hero {
    background: #fff;
    border-top: 8px solid var(--tni-blue);
    border-radius: 20px;
    text-align: center;
    padding: 60px 0 70px;
    margin: 50px auto;
    max-width: 1100px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  }
  .hero h1 {
    font-weight: 800;
    font-size: 2.4rem;
    color: var(--tni-blue);
    margin-bottom: .3rem;
  }
  .hero span {
    color: var(--tni-gray);
    font-size: 1rem;
  }

  /* ===== RESERVATION CARD ===== */
  .reservation-card {
    background: #fff;
    border: 1.5px solid #dbe3ef;
    border-radius: 18px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.05);
    transition: all .3s ease;
    overflow: hidden;
    position: relative;
  }
  .reservation-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
  }
  .reservation-card.ready {
    border: 1.5px solid var(--tni-green);
  }
  .reservation-card.cancelled {
    opacity: .7;
  }

  .reservation-card .card-body {
    padding: 1.5rem;
  }

  .book-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--tni-blue);
  }
  .book-author {
    font-size: .9rem;
    color: var(--tni-gray);
    margin-bottom: .5rem;
  }

  .info-line {
    font-size: .9rem;
    color: #555;
    margin-bottom: .3rem;
  }

  /* ===== BADGE ===== */
  .badge {
    font-size: .85rem;
    font-weight: 600;
    padding: .45em .8em;
    border-radius: 10px;
  }
  .badge.bg-warning {
    background-color: rgba(255,193,7,0.2)!important;
    color: #a07600!important;
    border: 1px solid rgba(255,193,7,0.3);
  }
  .badge.bg-success {
    background-color: rgba(40,167,69,0.2)!important;
    color: #1b7836!important;
    border: 1px solid rgba(40,167,69,0.3);
  }
  .badge.bg-secondary {
    background-color: rgba(108,117,125,0.15)!important;
    color: #495057!important;
    border: 1px solid rgba(108,117,125,0.25);
  }
  .badge.bg-primary {
    background-color: rgba(0,102,204,0.2)!important;
    color: #004a9f!important;
    border: 1px solid rgba(0,102,204,0.3);
  }

  /* ===== BUTTONS ===== */
  .custom-btn {
    min-width: 220px;
    height: 44px;
    font-weight: 600;
    border-width: 2px;
    border-radius: 10px;
    transition: all .25s ease;
  }
  .btn-outline-primary.custom-btn {
    border-color: var(--tni-blue);
    color: var(--tni-blue);
  }
  .btn-outline-primary.custom-btn:hover {
    background: var(--tni-blue);
    color: #fff !important;
  }
  .btn-outline-danger.custom-btn {
    border-color: var(--tni-red);
    color: var(--tni-red);
  }
  .btn-outline-danger.custom-btn:hover {
    background: var(--tni-red);
    color: #fff !important;
  }

  /* ===== PAGE TITLE ===== */
  .page-title {
    font-size: 1.9rem;
    font-weight: 700;
    color: #000;
    margin-bottom: 1.2rem;
  }
  .page-title span {
    color: var(--tni-red);
    font-weight: 600;
  }
</style>
@endsection


@section('content')

{{-- ===== HERO HEADER ===== --}}
<section class="hero">
  <div class="container">
    <h1>การจองของฉัน</h1>
    <span>(My Reservations)</span>
  </div>
</section>

<div class="container mb-5" style="max-width: 1100px;">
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

        <div class="col-md-4">
          <div class="reservation-card {{ $isReady ? 'ready' : ($isCancelled ? 'cancelled' : '') }}">
            <div class="card-body d-flex flex-column justify-content-between h-100">
              <div>
                <h5 class="book-title">{{ $res->book->title ?? '-' }}</h5>
                <p class="book-author">{{ $res->book->author ?? '-' }}</p>

                <p class="info-line">คิวที่: <b>{{ $res->queue_no }}</b></p>
                <p class="info-line">จองเมื่อ: <b>{{ $reservedAt }}</b></p>

                @if($isReady)
                  <p class="info-line">พร้อมรับ: <b>{{ $readyAt ?? '-' }}</b></p>
                  <p class="info-line">หมดสิทธิ์รับ: <b>{{ $expiredAt ?? '-' }}</b></p>
                @endif

                <p class="mt-2">
                  @if($res->status === 'pending')
                    <span class="badge bg-warning">รอคิว</span>
                  @elseif($isReady)
                    <span class="badge bg-success">พร้อมรับ</span>
                  @elseif($isCancelled)
                    <span class="badge bg-secondary">ยกเลิกแล้ว</span>
                  @elseif($isCompleted)
                    <span class="badge bg-primary">รับแล้ว</span>
                  @endif
                </p>
              </div>

              {{-- ปุ่มจัดการ --}}
              @if($res->status === 'pending')
                <form method="POST" action="{{ route('reservations.cancel', $res->id) }}" class="mt-auto action-cancel">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-outline-danger custom-btn w-100">ยกเลิกการจอง</button>
                </form>
              @elseif($isReady)
                <form method="POST" action="{{ route('reservations.pickup', $res->id) }}" class="mt-auto action-pickup">
                  @csrf
                  <button type="submit" class="btn btn-outline-primary custom-btn w-100">รับหนังสือ</button>
                </form>
              @endif
            </div>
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
document.addEventListener('DOMContentLoaded', () => {
  // ===== ยืนยันยกเลิก =====
  document.querySelectorAll('.action-cancel').forEach(form => {
    form.addEventListener('submit', e => {
      e.preventDefault();
      Swal.fire({
        title: 'ยืนยันยกเลิกการจอง?',
        text: 'หากยืนยัน การจองนี้จะถูกยกเลิก',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ไม่',
        confirmButtonColor: '#d32f2f',
        cancelButtonColor: '#6c757d'
      }).then(result => { if(result.isConfirmed) form.submit(); });
    });
  });

  // ===== ยืนยันรับหนังสือ =====
  document.querySelectorAll('.action-pickup').forEach(form => {
    form.addEventListener('submit', e => {
      e.preventDefault();
      Swal.fire({
        title: 'รับหนังสือ?',
        text: 'ระบบจะบันทึกการรับและสร้างรายการยืม',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'รับเลย',
        cancelButtonText: 'ยกเลิก',
        confirmButtonColor: '#0040a0',
        cancelButtonColor: '#cc0000'
      }).then(result => { if(result.isConfirmed) form.submit(); });
    });
  });

  // ===== แจ้งผลหลัง redirect =====
  @if(session('ok'))
    Swal.fire({ icon:'success', title:'สำเร็จ!', text:'{{ session('ok') }}', timer:1600, showConfirmButton:false });
  @elseif(session('error'))
    Swal.fire({ icon:'error', title:'ผิดพลาด!', text:'{{ session('error') }}' });
  @endif
});
</script>
@endsection
