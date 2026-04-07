{{-- resources/views/librarian/books/index.blade.php --}}
@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-light: #0074cc;
    --tni-gray: #6b7280;
    --tni-bg: #f5f7fa;
    --tni-red: #d32f2f;
    --tni-yellow: #f9a825;
  }

  body { background: var(--tni-bg); }

  /* ===== HERO HEADER ===== */
  .hero-card {
    background: #fff;
    border-radius: 20px;
    border-top: 8px solid var(--tni-blue);
    text-align: center;
    padding: 60px 0 70px;
    margin: 50px auto;
    max-width: 1100px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  }

  .hero-card h1 {
    font-weight: 800;
    font-size: 2.4rem;
    color: var(--tni-blue);
    margin-bottom: 0.3rem;
  }

  .hero-card span {
    font-size: 1rem;
    color: #6c757d;
    letter-spacing: 0.3px;
  }

  /* ===== TABLE CARD ===== */
  .card {
    border-radius: 20px;
    border: none;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  }

  /* ===== TABLE ===== */
  .table {
    border-collapse: separate;
    border-spacing: 0 8px;
  }

  .table thead th {
    background: #fff;
    color: #000; /* ✅ ตัวหนังสือหัวตารางสีดำ */
    font-weight: 700;
    text-transform: uppercase;
    padding: 1rem;
    font-size: 0.9rem;
    border-bottom: 2px solid #dee2e6;
    letter-spacing: 0.5px;
  }

  .table tbody tr {
    background: #fff;
    transition: all 0.25s ease;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.03);
  }

  .table tbody tr:hover {
    background: #fdfdfd;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.05);
  }

  .table td {
    padding: 1rem;
    vertical-align: middle;
    border-top: none !important;
    color: #333;
  }

  code {
    background: rgba(0,0,0,0.04);
    padding: 2px 5px;
    border-radius: 5px;
  }

  /* ===== ปุ่ม Action วงกลม ===== */
  .action-icon {
    width: 38px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 1.1rem;
    border: 1.8px solid transparent;
    transition: all .25s ease;
    margin: 0 3px;
  }

  .action-icon.edit {
    color: var(--tni-yellow);
    border-color: var(--tni-yellow);
  }
  .action-icon.edit:hover {
    background: var(--tni-yellow);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(249,168,37,0.4);
  }

  .action-icon.delete {
    color: var(--tni-red);
    border-color: var(--tni-red);
  }
  .action-icon.delete:hover {
    background: var(--tni-red);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(211,47,47,0.4);
  }

  /* ===== PAGINATION ===== */
  .pagination .page-item.active .page-link {
    background-color: var(--tni-blue);
    border-color: var(--tni-blue);
  }

  .pagination .page-link {
    color: var(--tni-blue);
    border-radius: 8px;
  }

  .pagination .page-link:hover {
    background-color: var(--tni-blue-light);
    color: #fff;
  }
</style>
@endsection

@section('content')
<div class="container">

  {{-- HERO HEADER --}}
  <div class="hero-card mb-5">
    <h1>จัดการหนังสือ</h1>
    <span>(Librarian)</span>
  </div>

  {{-- ALERT --}}
  @if(session('ok'))
    <div class="alert alert-success shadow-sm">{{ session('ok') }}</div>
  @elseif(session('error'))
    <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
  @endif

  {{-- MAIN CARD --}}
  <div class="card mb-5">
    <div class="card-body p-4">

      {{-- SEARCH + ADD --}}
      <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
        <form method="get" class="d-flex gap-2">
          <input type="text" class="form-control" name="q" value="{{ request('q') }}" placeholder="ค้นหาชื่อ / ผู้แต่ง / ISBN">
          <button class="btn btn-outline-primary">ค้นหา</button>
          @if(request('q'))
            <a href="{{ route('librarian.books.index') }}" class="btn btn-outline-secondary">ล้าง</a>
          @endif
        </form>

        <a href="{{ route('librarian.books.create') }}" class="btn btn-primary">
          <i class="bi bi-plus-lg"></i> เพิ่มหนังสือ
        </a>
      </div>

      {{-- TABLE --}}
      <div class="table-responsive">
        <table class="table align-middle text-center">
          <thead>
            <tr>
              <th>ลำดับ</th>
              <th>ชื่อหนังสือ</th>
              <th>ผู้แต่ง</th>
              <th>ISBN</th>
              <th>ปีพิมพ์</th>
              <th>ทั้งหมด</th>
              <th>ว่าง</th>
              <th>จัดการ</th>
            </tr>
          </thead>
          <tbody>
            @forelse($books as $i => $b)
              <tr>
                <td>{{ ($books->currentPage()-1)*$books->perPage() + ($i+1) }}</td>
                <td class="fw-semibold text-start">{{ $b->title }}</td>
                <td>{{ $b->author }}</td>
                <td><code>{{ $b->isbn }}</code></td>
                <td>{{ $b->year }}</td>

                {{-- ทั้งหมด --}}
                <td>
                  <div class="d-inline-flex align-items-center gap-2">
                    <form method="POST" action="{{ route('librarian.books.adjust', $b->id) }}">
                      @csrf
                      <input type="hidden" name="field" value="total">
                      <input type="hidden" name="op" value="sub">
                      <button type="submit" class="btn btn-sm btn-outline-secondary">−</button>
                    </form>
                    <span class="fw-semibold">{{ $b->total_copies }}</span>
                    <form method="POST" action="{{ route('librarian.books.adjust', $b->id) }}">
                      @csrf
                      <input type="hidden" name="field" value="total">
                      <input type="hidden" name="op" value="add">
                      <button type="submit" class="btn btn-sm btn-outline-secondary">+</button>
                    </form>
                  </div>
                </td>

                {{-- ว่าง --}}
                <td>
                  <div class="d-inline-flex align-items-center gap-2">
                    <form method="POST" action="{{ route('librarian.books.adjust', $b->id) }}">
                      @csrf
                      <input type="hidden" name="field" value="available">
                      <input type="hidden" name="op" value="sub">
                      <button type="submit" class="btn btn-sm btn-outline-secondary">−</button>
                    </form>
                    <span class="fw-bold text-danger">{{ $b->available_copies }}</span>
                    <form method="POST" action="{{ route('librarian.books.adjust', $b->id) }}">
                      @csrf
                      <input type="hidden" name="field" value="available">
                      <input type="hidden" name="op" value="add">
                      <button type="submit" class="btn btn-sm btn-outline-secondary">+</button>
                    </form>
                  </div>
                </td>

                {{-- ปุ่มจัดการ --}}
                <td>
                  <a href="{{ route('librarian.books.edit', $b->id) }}" class="action-icon edit" title="แก้ไข">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <button type="button" class="action-icon delete" title="ลบ" onclick="confirmDelete({{ $b->id }})">
                    <i class="bi bi-trash"></i>
                  </button>
                  <form id="delForm{{ $b->id }}" method="POST" action="{{ route('librarian.books.destroy', $b->id) }}" class="d-none">
                    @csrf @method('DELETE')
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-muted py-4">ไม่พบข้อมูล</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-4 d-flex justify-content-center">
        {{ $books->withQueryString()->links() }}
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(id){
  Swal.fire({
    title: 'ยืนยันการลบ?',
    text: 'คุณต้องการลบหนังสือรายการนี้หรือไม่',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d32f2f',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'ลบ',
    cancelButtonText: 'ยกเลิก'
  }).then(r=>{ if(r.isConfirmed) document.getElementById('delForm'+id).submit(); });
}
</script>
@endsection



