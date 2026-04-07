@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-light: #0066cc;
    --tni-gray: #6b7280;
    --tni-bg: #f5f7fa;
    --danger: #d32f2f;
  }

  body { background: var(--tni-bg); }

  /* ===== HERO HEADER ===== */
  .hero {
    background: #fff;
    border-top: 6px solid var(--tni-blue);
    border-radius: 20px;
    text-align: center;
    padding: 60px 0 70px;
    margin: 50px auto;
    max-width: 1100px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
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

  /* ===== CARD SECTION ===== */
  .book-card {
    background: #fff;
    border: none;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    padding: 2.5rem 2rem;
    margin-top: 2.5rem;
  }

  .book-card h4 {
    font-weight: 700;
    color: var(--tni-blue);
    margin-bottom: 1rem;
  }

  .book-detail {
    font-size: 1rem;
    color: #333;
    line-height: 1.6;
  }

  .book-detail p {
    margin-bottom: .5rem;
  }

  .book-detail b {
    color: var(--tni-blue);
  }

  /* ===== BUTTONS ===== */
  .btn-custom {
    min-width: 220px;
    height: 44px;
    font-weight: 600;
    border-width: 2px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all .25s ease;
  }

  .btn-outline-primary.btn-custom {
    color: var(--tni-blue);
    border-color: var(--tni-blue);
  }
  .btn-outline-primary.btn-custom:hover {
    background-color: var(--tni-blue);
    color: #fff;
  }

  .btn-outline-danger.btn-custom {
    color: var(--danger);
    border-color: var(--danger);
  }
  .btn-outline-danger.btn-custom:hover {
    background-color: var(--danger);
    color: #fff;
  }

  .btn-outline-secondary.btn-custom {
    color: #999;
    border-color: #ccc;
    cursor: not-allowed;
  }

  .mt-btn-group {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: .8rem;
    margin-top: 1.8rem;
  }
</style>
@endsection

@section('content')

{{-- ===== HERO HEADER ===== --}}
<section class="hero">
  <div class="container">
    <h1>รายละเอียดหนังสือ</h1>
    <span>(Book Details)</span>
  </div>
</section>

{{-- ===== BOOK CARD ===== --}}
<div class="container mb-5">
  <div class="book-card">
    <div class="text-center mb-4">
      <h4 class="fw-bold">{{ $book->title }}</h4>
    </div>

    <div class="book-detail">
      <p><b>ผู้แต่ง:</b> {{ $book->author }}</p>
      <p><b>หมวดหมู่:</b> {{ $book->category }}</p>
      <p><b>ISBN:</b> {{ $book->isbn ?? '-' }}</p>
      <p><b>จำนวนทั้งหมด:</b> {{ $book->total_copies }}</p>
      <p><b>เหลือให้ยืม:</b> {{ $book->available_copies }}</p>
      <p><b>รายละเอียด:</b> {{ $book->description ?? '-' }}</p>
    </div>

    <div class="mt-btn-group">
      @auth
        @if(auth()->user()->role === 'student')
          @if($book->available_copies > 0)
            <form method="POST" action="{{ route('loans.borrow', $book->id) }}" id="borrowForm">
              @csrf
              <button type="button" class="btn btn-outline-primary btn-custom" onclick="confirmBorrow()">
                ยืมหนังสือ
              </button>
            </form>
          @else
            <form method="POST" action="{{ route('reservations.store', $book->id) }}" id="reserveForm">
              @csrf
              <button type="button" class="btn btn-outline-danger btn-custom" onclick="confirmReserve()">
                จองหนังสือ
              </button>
            </form>
          @endif
        @else
          <button class="btn btn-outline-secondary btn-custom" disabled>
            สำหรับนักศึกษาเท่านั้น
          </button>
        @endif
      @else
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-custom">
          กรุณาเข้าสู่ระบบเพื่อยืมหรือจอง
        </a>
      @endauth

      <a href="{{ route('books.index') }}" class="btn btn-outline-primary btn-custom">
        กลับหน้ารายการหนังสือ
      </a>
    </div>
  </div>
</div>

{{-- ===== SWEETALERT ===== --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  function confirmBorrow() {
    Swal.fire({
      title: 'ยืนยันการยืมหนังสือ?',
      text: 'คุณต้องการยืมเล่มนี้ใช่ไหม',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#003366',
      cancelButtonColor: '#d32f2f',
      confirmButtonText: 'ยืมเลย',
      cancelButtonText: 'ยกเลิก'
    }).then((r)=>{ if(r.isConfirmed) document.getElementById('borrowForm').submit(); });
  }

  function confirmReserve() {
    Swal.fire({
      title: 'ยืนยันการจอง?',
      text: 'คุณต้องการจองหนังสือเล่มนี้ใช่ไหม',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#003366',
      cancelButtonColor: '#d32f2f',
      confirmButtonText: 'จองเลย',
      cancelButtonText: 'ยกเลิก'
    }).then((r)=>{ if(r.isConfirmed) document.getElementById('reserveForm').submit(); });
  }

  @if(session('success'))
    Swal.fire({ icon:'success', title:'{{ session('success') }}', timer:1800, showConfirmButton:false });
  @elseif(session('error'))
    Swal.fire({ icon:'error', title:'{{ session('error') }}', timer:1800, showConfirmButton:false });
  @endif
</script>
@endsection



