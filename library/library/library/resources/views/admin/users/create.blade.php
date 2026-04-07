@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="page-title">เพิ่มผู้ใช้ใหม่ <span>(Create User)</span></h3>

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

  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">ชื่อผู้ใช้</label>
          <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">อีเมล</label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">รหัสผ่าน</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">สิทธิ์ผู้ใช้</label>
          <select name="role" class="form-select" required>
            <option value="">-- เลือกสิทธิ์ --</option>
            <option value="admin"     {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="librarian" {{ old('role') === 'librarian' ? 'selected' : '' }}>Librarian</option>
            <option value="student"   {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
          </select>
        </div>

        <button class="btn btn-primary">บันทึก</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">ย้อนกลับ</a>
      </form>
    </div>
  </div>
</div>
@endsection
