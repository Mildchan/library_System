@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-light: #005bb5;
    --tni-bg: #f7f9fc;
    --tni-border: #e3e8ef;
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
    color: #6b7280;
    font-size: 1rem;
  }

  /* ===== CARD ===== */
  .card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    background: #fff;
  }

  /* ===== TABLE ===== */
  .table {
    border-collapse: separate;
    border-spacing: 0 12px;
  }

  thead th {
    background: #fff;
    color: var(--tni-blue);
    font-weight: 800;
    text-align: center;
    font-size: 1rem;
    padding: 1rem 1.2rem;
    border-bottom: 3px solid var(--tni-blue);
    text-transform: none;
  }

  thead th:first-child {
    border-top-left-radius: 12px;
  }

  thead th:last-child {
    border-top-right-radius: 12px;
  }

  tbody tr {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.05);
    transition: all 0.25s ease;
  }

  tbody tr:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
  }

  tbody td {
    border-top: none !important;
    padding: 1rem 1.2rem;
    vertical-align: middle;
  }

  /* ===== BADGES ===== */
  .badge {
    font-size: 0.85rem;
    font-weight: 700;
    border-radius: 8px;
    padding: 6px 12px;
  }

  .badge.bg-warning {
    background-color: #fff3cd !important;
    color: #856404 !important;
  }
  .badge.bg-success {
    background-color: #d4edda !important;
    color: #155724 !important;
  }
  .badge.bg-danger {
    background-color: #f8d7da !important;
    color: #721c24 !important;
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

{{-- ===== HERO HEADER ===== --}}
<section class="hero">
  <div class="container">
    <h1>รายการยืม–คืนหนังสือ</h1>
    <span>(Loan Records)</span>
  </div>
</section>

<div class="container mb-5">
  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table align-middle text-center">
          <thead>
            <tr>
              <th style="width: 80px;">ลำดับ</th>
              <th>ชื่อหนังสือ</th>
              <th style="width: 16%;">ผู้ยืม</th>
              <th style="width: 12%;">วันที่ยืม</th>
              <th style="width: 12%;">กำหนดคืน</th>
              <th style="width: 12%;">วันที่คืน</th>
              <th style="width: 10%;">สถานะ</th>
              <th style="width: 10%;">ค่าปรับ</th>
            </tr>
          </thead>
          <tbody>
            @forelse($loans as $loan)
              <tr>
                <td>{{ ($loans->currentPage() - 1) * $loans->perPage() + $loop->iteration }}</td>
                <td class="text-start fw-semibold">
                  {{ $loan->book->title ?? '-' }}
                  <div class="small text-muted">{{ $loan->book->author ?? '' }}</div>
                </td>
                <td>{{ $loan->user->name ?? '-' }}</td>
                <td>{{ optional($loan->borrowed_at)->format('d/m/Y') ?? '-' }}</td>
                <td>{{ optional($loan->due_at)->format('d/m/Y') ?? '-' }}</td>
                <td>{{ optional($loan->returned_at)->format('d/m/Y') ?? '-' }}</td>
                <td>
                  @if($loan->status === 'borrowed')
                    <span class="badge bg-warning">ยืมอยู่</span>
                  @elseif($loan->status === 'returned')
                    <span class="badge bg-success">คืนแล้ว</span>
                  @elseif($loan->status === 'overdue')
                    <span class="badge bg-danger">เกินกำหนด</span>
                  @else
                    <span class="badge bg-secondary">{{ $loan->status }}</span>
                  @endif
                </td>
                <td>
                  {{ $loan->fine_amount > 0 ? number_format($loan->fine_amount, 2).' ฿' : '-' }}
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-4">ไม่มีข้อมูล</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- ===== Pagination & Summary ===== --}}
    <div class="card-footer bg-white">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="small text-muted">รวม {{ $loans->total() }} รายการ</div>
        {{ $loans->links() }}
      </div>
    </div>
  </div>
</div>
@endsection




