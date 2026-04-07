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

  /* ===== CARD ===== */
  .card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    background: #fff;
  }

  .card-body {
    padding: 2rem 2.5rem;
  }

  /* ===== FORM ===== */
  .form-label {
    font-weight: 600;
    color: var(--tni-blue);
  }

  .form-control,
  .form-select {
    border: 1.5px solid #d0d7e2;
    border-radius: 10px;
    padding: 0.6rem 0.8rem;
    transition: all .2s ease;
  }

  .form-control:focus,
  .form-select:focus {
    border-color: var(--tni-blue-light);
    box-shadow: 0 0 0 0.15rem rgba(0,102,204,0.15);
  }

  /* ===== BUTTONS ===== */
  .btn-update {
    background: var(--tni-blue);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 10px;
    padding: 0.55rem 1.3rem;
    transition: all 0.3s ease;
  }

  .btn-update:hover {
    background: var(--tni-blue-light);
    transform: translateY(-2px);
  }

  .btn-back {
    background: #e9ecef;
    color: #333;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    padding: 0.55rem 1.3rem;
    transition: all 0.3s ease;
  }

  .btn-back:hover {
    background: #dfe3e8;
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
    <h1>แก้ไขข้อมูลผู้ใช้</h1>
    <span>(Edit User)</span>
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

  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">ชื่อผู้ใช้</label>
          <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">อีเมล</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">สิทธิ์ผู้ใช้</label>
          <select name="role" class="form-select" required>
            <option value="admin"     {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="librarian" {{ old('role', $user->role) === 'librarian' ? 'selected' : '' }}>Librarian</option>
            <option value="student"   {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>Student</option>
          </select>
        </div>

        <div class="mb-4">
          <label class="form-label">รหัสผ่านใหม่ <span class="text-muted">(ไม่กรอก = ไม่เปลี่ยน)</span></label>
          <input type="password" name="password" class="form-control" placeholder="ใส่เฉพาะเมื่ออยากเปลี่ยนรหัสผ่าน">
        </div>

        <div class="d-flex gap-2 justify-content-end">
          <button type="submit" class="btn btn-update"><i class="bi bi-save me-1"></i> อัปเดต</button>
          <a href="{{ route('admin.users.index') }}" class="btn btn-back"><i class="bi bi-arrow-left me-1"></i> ย้อนกลับ</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
