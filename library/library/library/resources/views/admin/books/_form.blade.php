@php
  // ค่าดีฟอลต์สำหรับ create/edit
  $title  = old('title',  $book->title  ?? '');
  $author = old('author', $book->author ?? '');
  $isbn   = old('isbn',   $book->isbn   ?? '');
  $year   = old('year',   $book->year   ?? '');
@endphp

{{-- ข้อความ error รวมแบบบล็อกเดียว --}}
@if ($errors->any())
  <div class="alert alert-danger">
    <div class="fw-semibold mb-1">ไม่สามารถบันทึกข้อมูลได้:</div>
    <ul class="mb-0 ps-3">
      @foreach ($errors->all() as $msg)
        <li>{{ $msg }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">ชื่อหนังสือ <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
           value="{{ $title }}" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">ผู้แต่ง <span class="text-danger">*</span></label>
    <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
           value="{{ $author }}" required>
    @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">ISBN <span class="text-danger">*</span></label>
    <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
           value="{{ $isbn }}" placeholder="เช่น 9780131103627 หรือ 0131103628" required>
    @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">ปีพิมพ์ <span class="text-danger">*</span></label>
    <input type="number" name="year" class="form-control @error('year') is-invalid @enderror"
           value="{{ $year }}" min="1000" max="9999" required>
    @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>
