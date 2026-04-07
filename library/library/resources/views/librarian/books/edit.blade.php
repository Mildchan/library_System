@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-light: #0073e6;
    --tni-gray: #6b7280;
    --tni-bg: #f6f8fb;
    --danger: #d32f2f;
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

  /* ===== CARD ===== */
  .card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    background: #fff;
  }
  .card-body { padding: 2rem 2.5rem; }

  /* ===== FORM ===== */
  .form-label {
    font-weight: 600;
    color: var(--tni-blue);
  }
  .form-control, .form-select {
    border: 1.5px solid #d0d7e2;
    border-radius: 10px;
    padding: 0.6rem 0.8rem;
    transition: all .2s ease;
  }
  .form-control:focus, .form-select:focus {
    border-color: var(--tni-blue-light);
    box-shadow: 0 0 0 0.15rem rgba(0,102,204,0.15);
  }

  /* ===== BUTTONS ===== */
  .btn-primary {
    background: var(--tni-blue);
    border: none;
    border-radius: 10px;
    padding: 0.55rem 1.3rem;
    font-weight: 600;
    transition: all 0.25s;
  }
  .btn-primary:hover {
    background: var(--tni-blue-light);
    transform: translateY(-2px);
  }

  .btn-warning {
    background: #f9c74f;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    color: #000;
    padding: 0.55rem 1.3rem;
    transition: all .25s;
  }
  .btn-warning:hover {
    background: #ffb703;
    transform: translateY(-2px);
  }

  .btn-outline-secondary {
    border: 1.8px solid #adb5bd;
    color: #495057;
    font-weight: 600;
    border-radius: 10px;
    transition: all .25s ease;
  }
  .btn-outline-secondary:hover {
    background: #adb5bd;
    color: #fff;
    transform: translateY(-2px);
  }

  /* ===== ADJUST BOX ===== */
  .adjust-box {
    border: 1.6px solid #dee2e6;
    border-radius: 16px;
    padding: 1.2rem 1.5rem;
    transition: all .25s ease;
  }
  .adjust-box:hover {
    border-color: var(--tni-blue-light);
    box-shadow: 0 4px 14px rgba(0,0,0,0.05);
  }
  .adjust-box .btn {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 1.1rem;
  }

  /* ===== ALERT ===== */
  .alert {
    border-radius: 12px;
    font-weight: 500;
  }
</style>
@endsection

@section('content')

{{-- ===== HERO HEADER ===== --}}
<section class="hero">
  <div class="container">
    <h1>แก้ไขข้อมูลหนังสือ</h1>
    <span>(Edit Book)</span>
  </div>
</section>

<div class="container mb-5" style="max-width: 950px;">

  {{-- Alerts --}}
  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @elseif(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  {{-- ===== FORM ===== --}}
  <div class="card mb-4">
    <div class="card-body">
      <form method="POST" action="{{ route('librarian.books.update', $book->id) }}" novalidate>
        @csrf
        @method('PUT')
        @include('librarian.books._form', ['mode' => 'edit'])

        <div class="mt-4 d-flex gap-2 justify-content-end">
          <button class="btn btn-warning">
            <i class="bi bi-arrow-repeat me-1"></i> อัปเดต
          </button>
          <a href="{{ route('librarian.books.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> ย้อนกลับ
          </a>
        </div>
      </form>
    </div>
  </div>

  {{-- ===== ปรับจำนวนเล่ม ===== --}}
  <div class="card">
    <div class="card-body">
      <h5 class="fw-bold mb-3" style="color:var(--tni-blue)">จำนวนเล่มทั้งหมด</h5>
      <div class="row g-3">
        {{-- ทั้งหมด --}}
        <div class="col-md-6">
          <div class="adjust-box h-100">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <div class="text-muted small">จำนวนทั้งหมด</div>
                <div class="fs-3 fw-bold text-primary">{{ $book->total_copies }}</div>
              </div>
              <div class="d-flex gap-2">
                <form method="POST" action="{{ route('librarian.books.adjust', $book->id) }}">
                  @csrf
                  <input type="hidden" name="field" value="total">
                  <input type="hidden" name="op" value="sub">
                  <button type="submit" class="btn btn-outline-danger" title="ลดจำนวนทั้งหมด 1">−</button>
                </form>
                <form method="POST" action="{{ route('librarian.books.adjust', $book->id) }}">
                  @csrf
                  <input type="hidden" name="field" value="total">
                  <input type="hidden" name="op" value="add">
                  <button type="submit" class="btn btn-outline-primary" title="เพิ่มจำนวนทั้งหมด 1">+</button>
                </form>
              </div>
            </div>
            <div class="small text-muted mt-2">* ลดไม่ได้หากทำให้เล่มว่าง &gt; ทั้งหมด</div>
          </div>
        </div>

        {{-- ว่าง --}}
        <div class="col-md-6">
          <div class="adjust-box h-100">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <div class="text-muted small">เล่มว่าง</div>
                <div class="fs-3 fw-bold text-success">{{ $book->available_copies }}</div>
              </div>
              <div class="d-flex gap-2">
                <form method="POST" action="{{ route('librarian.books.adjust', $book->id) }}">
                  @csrf
                  <input type="hidden" name="field" value="available">
                  <input type="hidden" name="op" value="sub">
                  <button type="submit" class="btn btn-outline-danger" title="ลดเล่มว่าง 1">−</button>
                </form>
                <form method="POST" action="{{ route('librarian.books.adjust', $book->id) }}">
                  @csrf
                  <input type="hidden" name="field" value="available">
                  <input type="hidden" name="op" value="add">
                  <button type="submit" class="btn btn-outline-primary" title="เพิ่มเล่มว่าง 1">+</button>
                </form>
              </div>
            </div>
            <div class="small text-muted mt-2">* เล่มว่างต้องไม่เกินจำนวนทั้งหมด</div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
