@extends('layouts.app')

@section('content')
<div class="container page-container">
  <h3 class="page-title">รายละเอียดหนังสือ <span>(Book Details)</span></h3>

  <div class="card shadow-sm border-0 p-4">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <h4 class="fw-bold text-primary mb-3">{{ $book->title }}</h4>

        <p class="mb-1"><b>ผู้แต่ง:</b> {{ $book->author }}</p>
        <p class="mb-1"><b>หมวดหมู่:</b> {{ $book->category }}</p>
        <p class="mb-1"><b>จำนวนทั้งหมด:</b> {{ $book->total_copies }}</p>
        <p class="mb-1"><b>เหลือให้ยืม:</b> {{ $book->available_copies }}</p>
        <p class="mb-3"><b>รายละเอียด:</b> {{ $book->description ?? '-' }}</p>

        {{-- ปุ่มยืมหรือจอง: แสดงเฉพาะ student เท่านั้น --}}
        <div class="mt-4">
          @auth
            @if(auth()->user()->role === 'student')
              @if($book->available_copies > 0)
                <form method="POST" action="{{ route('loans.borrow', $book->id) }}" id="borrowForm" class="d-inline-block me-2">
                  @csrf
                  <button type="button" class="btn btn-outline-primary custom-btn" onclick="confirmBorrow()">
                    ยืมหนังสือ
                  </button>
                </form>
              @else
                <form method="POST" action="{{ route('reservations.store', $book->id) }}" id="reserveForm" class="d-inline-block me-2">
                  @csrf
                  <button type="button" class="btn btn-outline-danger custom-btn" onclick="confirmReserve()">
                    จองหนังสือ
                  </button>
                </form>
              @endif
            @else
              {{-- บรรณารักษ์/แอดมิน: ดูได้อย่างเดียว --}}
              <button class="btn btn-outline-secondary custom-btn me-2" disabled>
                สำหรับนักศึกษาเท่านั้น
              </button>
            @endif
          @else
            <a href="{{ route('login') }}" class="btn btn-outline-primary custom-btn me-2">
              กรุณาเข้าสู่ระบบเพื่อยืมหรือจอง
            </a>
          @endauth

          {{-- ปุ่มกลับหน้าหลัก --}}
          <a href="{{ route('books.index') }}" class="btn btn-outline-primary custom-btn">
            กลับหน้ารายการหนังสือ
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ===== SWEETALERT ===== --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  function confirmBorrow() {
    Swal.fire({
      title: 'ยืนยันการยืมหนังสือ?',
      text: "คุณต้องการยืมเล่มนี้ใช่ไหม",
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#0040a0',
      cancelButtonColor: '#cc0000',
      confirmButtonText: 'ยืมเลย',
      cancelButtonText: 'ยกเลิก'
    }).then((r)=>{ if(r.isConfirmed) document.getElementById('borrowForm').submit(); });
  }

  function confirmReserve() {
    Swal.fire({
      title: 'ยืนยันการจอง?',
      text: "คุณต้องการจองหนังสือเล่มนี้ใช่ไหม",
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#0040a0',
      cancelButtonColor: '#cc0000',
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

{{-- ===== ปรับสไตล์ปุ่มให้ตรงกับธีม ===== --}}
<style>
  .custom-btn {
    min-width: 260px;
    height: 44px;
    font-weight: 500;
    border-width: 1.8px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    vertical-align: middle;
    transition: all 0.25s ease-in-out;
  }
  .btn-outline-primary.custom-btn {
    color: #0040a0;
    border-color: #0040a0;
  }
  .btn-outline-primary.custom-btn:hover {
    background-color: #0040a0 !important;
    color: #fff !important;
  }
  .btn-outline-danger.custom-btn {
    color: #cc0000;
    border-color: #cc0000;
  }
  .btn-outline-danger.custom-btn:hover {
    background-color: #cc0000 !important;
    color: #fff !important;
  }
</style>
@endsection
