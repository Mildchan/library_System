@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-dark: #002244;
    --tni-blue-light: #0055a5;
    --tni-gray: #f5f6f8;
  }

  body {
    background: var(--tni-gray);
  }

  /* ===== Title ===== */
  .page-title {
    font-weight: 700;
    color: var(--tni-blue);
    border-left: 6px solid var(--tni-blue);
    padding-left: 12px;
    margin-bottom: 1.5rem;
  }
  .page-title span {
    color: #777;
    font-weight: 400;
    font-size: 0.9rem;
  }

  /* ===== Card ===== */
  .card {
    border-radius: 12px;
    background: #fff;
    transition: all 0.25s ease;
  }
  .card:hover {
    box-shadow: 0 6px 14px rgba(0, 51, 102, 0.15);
  }

  /* ===== Search Form ===== */
  .form-control {
    border-radius: 8px;
    border-color: #ddd;
  }
  .form-control:focus {
    border-color: var(--tni-blue);
    box-shadow: 0 0 0 0.15rem rgba(0, 51, 102, 0.25);
  }

  /* ===== Buttons ===== */
  .btn-outline-primary {
    border: 2px solid var(--tni-blue);
    color: var(--tni-blue);
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.25s ease;
  }
  .btn-outline-primary:hover {
    background-color: var(--tni-blue-light);
    color: #fff;
  }

  .btn-primary {
    background-color: var(--tni-blue);
    border: none;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.25s ease;
  }
  .btn-primary:hover {
    background-color: var(--tni-blue-light);
  }

  .btn-outline-warning {
    border: 2px solid #f0ad4e;
    color: #f0ad4e;
    font-weight: 600;
  }
  .btn-outline-warning:hover {
    background: #f0ad4e;
    color: #fff;
  }

  .btn-outline-danger {
    border: 2px solid #d9534f;
    color: #d9534f;
    font-weight: 600;
  }
  .btn-outline-danger:hover {
    background: #d9534f;
    color: #fff;
  }

  /* ===== Table ===== */
  table {
    border-radius: 10px;
    overflow: hidden;
  }
  thead.table-dark {
    background: var(--tni-blue);
    color: #fff;
  }
  tbody tr:hover {
    background-color: #eef4fb;
  }

  /* ===== Pagination ===== */
  .pagination .page-item.active .page-link {
    background-color: var(--tni-blue);
    border-color: var(--tni-blue);
  }
  .pagination .page-link {
    color: var(--tni-blue);
  }
  .pagination .page-link:hover {
    background-color: var(--tni-blue-light);
    color: #fff;
  }

  /* ===== SweetAlert button styling ===== */
  .swal2-confirm {
    background-color: #cc0000 !important;
    border: none !important;
  }
  .swal2-cancel {
    background-color: #6c757d !important;
  }
</style>
@endsection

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
              <th style="width: 80px" class="text-center">ลำดับ</th>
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

