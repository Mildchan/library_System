@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="page-title">แก้ไขข้อมูลผู้ใช้ <span>(Edit User)</span></h3>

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

        <div class="mb-3">
          <label class="form-label">รหัสผ่านใหม่ <span class="text-muted">(ไม่กรอก = ไม่เปลี่ยน)</span></label>
          <input type="password" name="password" class="form-control" placeholder="ใส่เฉพาะเมื่ออยากเปลี่ยนรหัสผ่าน">
        </div>

        <button class="btn btn-warning">อัปเดต</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">ย้อนกลับ</a>
      </form>
    </div>
  </div>
</div>
@endsection
