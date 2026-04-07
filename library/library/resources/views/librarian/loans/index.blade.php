@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-light: #0073e6;
    --tni-gray: #6b7280;
    --tni-bg: #f6f8fb;
    --tni-red: #d32f2f;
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

  /* ===== TABLE (หัวตารางตัวอักษรสีดำ) ===== */
  .table {
    border-collapse: separate;
    border-spacing: 0 10px;
  }

  .table thead th {
    background: #fff;
    color: #000; /* เปลี่ยนเป็นสีดำเข้ม */
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.9rem;
    border-bottom: 2px solid #dee2e6;
    padding: 1rem;
    text-align: center;
    letter-spacing: 0.4px;
  }

  .table tbody tr {
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    border-radius: 12px;
    transition: all .25s ease;
  }

  .table tbody tr:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.07);
  }

  .table td {
    border-top: none !important;
    padding: 1rem;
    vertical-align: middle;
  }

  .table tbody tr td:first-child {
    border-top-left-radius: 12px;
    border-bottom-left-radius: 12px;
  }

  .table tbody tr td:last-child {
    border-top-right-radius: 12px;
    border-bottom-right-radius: 12px;
  }

  /* ===== BADGES ===== */
  .badge {
    font-size: .85rem;
    font-weight: 600;
    padding: .45em .8em;
    border-radius: 10px;
  }
  .badge.bg-warning {
    background-color: rgba(255, 193, 7, 0.2) !important;
    color: #c18400 !important;
    border: 1px solid rgba(255, 193, 7, 0.35);
  }
  .badge.bg-success {
    background-color: rgba(40, 167, 69, 0.2) !important;
    color: #207d3c !important;
    border: 1px solid rgba(40, 167, 69, 0.35);
  }
  .badge.bg-danger {
    background-color: rgba(220, 53, 69, 0.2) !important;
    color: #a00014 !important;
    border: 1px solid rgba(220, 53, 69, 0.35);
  }
  .badge.bg-secondary {
    background-color: rgba(108, 117, 125, 0.15) !important;
    color: #495057 !important;
    border: 1px solid rgba(108, 117, 125, 0.25);
  }

  /* ===== PAGINATION ===== */
  .pagination .page-link {
    border-radius: 8px !important;
    color: var(--tni-blue);
  }
  .pagination .page-item.active .page-link {
    background: var(--tni-blue);
    border-color: var(--tni-blue);
    color: #fff;
  }

  /* ===== PAGE TITLE ===== */
  .page-title {
    font-size: 1.9rem;
    font-weight: 700;
    color: #000;
    margin-bottom: .25rem;
  }
  .page-title span {
    color: var(--tni-red);
    font-weight: 600;
  }
</style>
@endsection

@section('content')

{{-- ===== HERO HEADER ===== --}}
<section class="hero">
  <div class="container">
    <h1>รายการยืม–คืนหนังสือ</h1>
    <span>(Borrow & Return)</span>
  </div>
</section>

<div class="container mb-5" style="max-width: 1100px;">

  {{-- ===== ตารางรายการ ===== --}}
  @php
    use Illuminate\Support\Carbon;
    $fmt = function ($v, $withTime = false) {
      if (!$v) return '-';
      try {
        $c = $v instanceof \Carbon\Carbon ? $v : Carbon::parse($v);
        return $c->format($withTime ? 'd/m/Y H:i' : 'd/m/Y');
      } catch (\Throwable $e) { return '-'; }
    };
  @endphp

  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle text-center">
          <thead>
            <tr>
              <th>ลำดับ</th>
              <th>ชื่อผู้ยืม</th>
              <th>ชื่อหนังสือ</th>
              <th>วันที่ยืม</th>
              <th>กำหนดคืน</th>
              <th>วันที่คืน</th>
              <th>สถานะ</th>
            </tr>
          </thead>
          <tbody>
            @forelse($loans as $l)
              <tr>
                <td>{{ $loans->firstItem() + $loop->index }}</td>
                <td>{{ $l->user->name ?? '-' }}</td>
                <td class="fw-semibold text-start">{{ $l->book->title ?? '-' }}</td>
                <td>{{ $fmt($l->borrowed_at) }}</td>
                <td>{{ $fmt($l->due_at) }}</td>
                <td>{{ $fmt($l->returned_at) }}</td>
                <td>
                  @if($l->status === 'borrowed')
                    <span class="badge bg-warning">กำลังยืม</span>
                  @elseif($l->status === 'returned')
                    <span class="badge bg-success">คืนแล้ว</span>
                  @elseif($l->status === 'overdue')
                    <span class="badge bg-danger">เกินกำหนด</span>
                  @else
                    <span class="badge bg-secondary">{{ $l->status ?? '-' }}</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted py-4">ยังไม่มีข้อมูลการยืม–คืน</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-center mt-4">
        {{ $loans->links() }}
      </div>
    </div>
  </div>
</div>
@endsection


