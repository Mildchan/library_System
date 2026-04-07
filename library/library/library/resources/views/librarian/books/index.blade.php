@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="page-title">จัดการหนังสือ <span>(Librarian)</span></h3>

  {{-- alert --}}
  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @elseif(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="card shadow-sm border-0">
    <div class="card-body">
      <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
        <form method="get" class="d-flex gap-2">
          <input type="text" class="form-control" name="q" value="{{ request('q') }}" placeholder="ค้นหาชื่อ/ผู้แต่ง/ISBN">
          <button class="btn btn-outline-primary">ค้นหา</button>
          @if(request('q'))
            <a href="{{ route('librarian.books.index') }}" class="btn btn-outline-secondary">ล้าง</a>
          @endif
        </form>

        <a href="{{ route('librarian.books.create') }}" class="btn btn-primary">
          <i class="bi bi-plus-lg"></i> เพิ่มหนังสือ
        </a>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-dark">
            <tr>
              <th style="width: 80px" class="text-center">#</th>
              <th>ชื่อหนังสือ</th>
              <th style="width: 20%">ผู้แต่ง</th>
              <th style="width: 12%">ISBN</th>
              <th style="width: 10%" class="text-center">ปีพิมพ์</th>
              <th style="width: 16%" class="text-center">จัดการ</th>
            </tr>
          </thead>
          <tbody>
            @forelse($books as $i => $b)
              <tr>
                <td class="text-center">
                  {{ ($books->currentPage()-1)*$books->perPage() + ($i+1) }}
                </td>
                <td class="fw-semibold">{{ $b->title }}</td>
                <td>{{ $b->author }}</td>
                <td><code>{{ $b->isbn }}</code></td>
                <td class="text-center">{{ $b->year }}</td>
                <td class="text-center">
                  <a href="{{ route('librarian.books.edit', $b->id) }}" class="btn btn-sm btn-outline-warning">
                    แก้ไข
                  </a>
                  <form method="POST" action="{{ route('librarian.books.destroy', $b->id) }}" class="d-inline-block del-form">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">ลบ</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center text-muted py-4">ไม่พบข้อมูล</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-center mt-3">
        {{ $books->withQueryString()->links() }}
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.querySelectorAll('.del-form').forEach(frm => {
    frm.addEventListener('submit', e => {
      e.preventDefault();
      Swal.fire({
        title: 'ยืนยันการลบ?',
        text: 'คุณต้องการลบหนังสือรายการนี้หรือไม่',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#cc0000',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'ลบ',
        cancelButtonText: 'ยกเลิก'
      }).then(r => { if (r.isConfirmed) frm.submit(); });
    });
  });
</script>
@endsection
