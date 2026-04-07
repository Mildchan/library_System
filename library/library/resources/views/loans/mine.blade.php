@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-light: #0066cc;
    --tni-bg: #f7f9fc;
    --tni-border: #d9e3f0;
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
    box-shadow: 0 6px 18px rgba(0,0,0,0.05);
  }
  .hero h1 {
    font-weight: 800;
    font-size: 2.4rem;
    color: var(--tni-blue);
    margin-bottom: .3rem;
  }
  .hero span {
    color: #6b7280;
    font-size: 1rem;
  }

  /* ===== CARD BOOK STYLE ===== */
  .book-card {
    border: 1.5px solid var(--tni-border);
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    transition: all .25s ease;
    padding: 1.3rem 1.4rem;
  }
  .book-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
  }

  .book-title {
    font-weight: 700;
    font-size: 1.05rem;
    color: var(--tni-blue);
    margin-bottom: .3rem;
  }
  .book-author {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 0.7rem;
  }

  .book-info {
    font-size: 0.9rem;
    color: #333;
    margin-bottom: .3rem;
  }
  .book-info b {
    color: var(--tni-blue);
  }

  /* ===== BADGE ===== */
  .badge {
    font-size: .85rem;
    font-weight: 600;
    padding: .45em .8em;
    border-radius: 10px;
    margin-top: .5rem;
  }
  .badge.bg-warning {
    background-color: #fff8e1 !important;
    color: #a07000 !important;
  }
  .badge.bg-success {
    background-color: #e3f4e7 !important;
    color: #1b5e20 !important;
  }
  .badge.bg-danger {
    background-color: #fdecea !important;
    color: #b71c1c !important;
  }

  /* ===== BUTTON ===== */
  .custom-btn {
    width: 100%;
    height: 40px;
    border: 1.6px solid var(--tni-blue-light);
    color: var(--tni-blue-light);
    border-radius: 8px;
    background: #eaf2fb;
    font-weight: 600;
    transition: all .25s ease;
  }
  .custom-btn:hover {
    background: var(--tni-blue-light);
    color: #fff;
  }

  /* ===== PAGE TITLE ===== */
  .page-container {
    max-width: 1100px;
  }
  .page-title {
    font-size: 1.9rem;
    font-weight: 700;
    color: #000;
    margin-bottom: 1rem;
  }
  .page-title span {
    color: var(--tni-blue-light);
    font-weight: 600;
  }
</style>
@endsection


@section('content')

{{-- ===== HERO HEADER ===== --}}
<section class="hero">
  <div class="container">
    <h1>หนังสือที่ฉันยืม</h1>
    <span>(My Loans)</span>
  </div>
</section>

<div class="container page-container mb-5">
  @php use Illuminate\Support\Carbon; @endphp

  @if($loans->count() == 0)
    <div class="alert alert-info text-center">ยังไม่มีประวัติการยืม</div>
  @endif

  <div class="row g-4">
    @foreach($loans as $loan)
      <div class="col-md-3 col-sm-6">
        <div class="book-card h-100">
          <div>
            <h5 class="book-title">{{ $loan->book->title }}</h5>
            <p class="book-author">{{ $loan->book->author ?? '-' }}</p>
            <p class="book-info">คิวที่: <b>{{ $loan->id }}</b></p>
            <p class="book-info">จองเมื่อ: <b>{{ $loan->borrowed_at ? Carbon::parse($loan->borrowed_at)->format('d/m/Y H:i') : '-' }}</b></p>

            @if($loan->status === 'borrowed')
              <span class="badge bg-warning">กำลังยืม</span>
            @elseif($loan->status === 'returned')
              <span class="badge bg-success">คืนแล้ว</span>
            @elseif($loan->status === 'overdue')
              <span class="badge bg-danger">เกินกำหนด</span>
            @endif
          </div>

          @if(in_array($loan->status, ['borrowed','overdue']))
            <form method="POST" action="{{ route('loans.return', $loan->id) }}" class="mt-3 return-form">
              @csrf
              <button type="submit" class="custom-btn">คืนหนังสือ</button>
            </form>
          @endif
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
        confirmButtonColor: '#003366',
        cancelButtonColor: '#cc0000'
      }).then(result => { if(result.isConfirmed) form.submit(); });
    });
  });

  @if(session('ok'))
    Swal.fire({ icon:'success', title:'สำเร็จ', text:'{{ session('ok') }}', showConfirmButton:false, timer:1800 });
  @endif
  @if(session('error'))
    Swal.fire({ icon:'error', title:'เกิดข้อผิดพลาด', text:'{{ session('error') }}', confirmButtonColor:'#cc0000' });
  @endif
});
</script>
@endsection
