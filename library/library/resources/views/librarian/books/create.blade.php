@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-light: #0073e6;
    --tni-gray: #6b7280;
    --tni-bg: #f6f8fb;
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

  /* ===== FORM CARD ===== */
  .card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    background: #fff;
  }
  .card-body {
    padding: 2rem 2.5rem;
  }

  /* ===== FORM ELEMENTS ===== */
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

  /* ===== GRID (แก้ spacing ให้นุ่มกว่าเดิม) ===== */
  .row.g-3 {
    row-gap: 1.25rem !important;
    column-gap: 1rem !important;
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
  .btn-secondary {
    background: #e9ecef;
    color: #333;
    border: none;
    border-radius: 10px;
    padding: 0.55rem 1.3rem;
    font-weight: 600;
    transition: all 0.25s;
  }
  .btn-secondary:hover {
    background: #dfe3e8;
    color: #000;
    transform: translateY(-2px);
  }

  /* ===== ALERTS ===== */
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
    <h1>เพิ่มหนังสือใหม่</h1>
    <span>(Add Book)</span>
  </div>
</section>

{{-- ===== MAIN CONTENT ===== --}}
<div class="container mb-5" style="max-width: 850px;">

  {{-- Alerts --}}
  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @elseif(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  {{-- Validation Errors --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <div class="fw-semibold mb-1">กรุณาตรวจสอบข้อมูลที่กรอก:</div>
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- ===== FORM CARD ===== --}}
  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('librarian.books.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">ชื่อหนังสือ <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">ผู้แต่ง <span class="text-danger">*</span></label>
            <input type="text" name="author" class="form-control" value="{{ old('author') }}" required>
          </div>

          <div class="col-md-8">
            <label class="form-label">ISBN <span class="text-danger">*</span></label>
            <input type="text" name="isbn" class="form-control" placeholder="เช่น 9780131103627 หรือ 0131103628" value="{{ old('isbn') }}" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">ปีพิมพ์ <span class="text-danger">*</span></label>
            <input type="number" name="year" class="form-control" min="1900" max="2099" value="{{ old('year') }}" required>
          </div>

          <div class="col-12">
            <label class="form-label">คำอธิบาย</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
          </div>
        </div>

        <div class="d-flex gap-2 justify-content-end mt-4">
          <button class="btn btn-primary">
            <i class="bi bi-save me-1"></i> บันทึก
          </button>
          <a href="{{ route('librarian.books.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> ย้อนกลับ
          </a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection


