@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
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
  .card-body { padding: 2rem 2.5rem; }

  /* ===== TABLE ===== */
  .table {
    border-collapse: separate;
    border-spacing: 0 10px;
  }
  .table thead th {
    background: #fff;
    color: #000;
    font-weight: 700;
    text-transform: uppercase;
    border-bottom: 2px solid #dee2e6;
    padding: 1rem;
    text-align: center;
  }
  .table tbody tr {
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all .25s ease;
  }
  .table tbody tr:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.07);
  }
  .table td {
    border-top: none !important;
    padding: 1rem;
  }

  /* ===== BADGES (Soft Flat Rounded) ===== */
  .badge {
    display: inline-block;
    font-size: .85rem;
    font-weight: 600;
    padding: .5em 1em;
    border-radius: 999px;
    border: 1px solid transparent;
  }
  .badge.bg-warning {
    background-color: #fff3cd !important;
    color: #856404 !important;
    border-color: #ffeeba !important;
  }
  .badge.bg-success {
    background-color: #d4edda !important;
    color: #155724 !important;
    border-color: #c3e6cb !important;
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
</style>
@endsection

@section('content')

{{-- ===== HERO HEADER ===== --}}
<section class="hero">
  <div class="container">
    <h1>รายการค่าปรับหนังสือ</h1>
    <span>(Book Fines)</span>
  </div>
</section>

<div class="container mb-5" style="max-width: 1100px;">

  {{-- ===== ALERT ===== --}}
  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @elseif(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  {{-- ===== TABLE ===== --}}
  <div class="card">
    <div class="card-body">
      @if($fines->count())
        <div class="table-responsive">
          <table class="table align-middle text-center">
            <thead>
              <tr>
                <th>#</th>
                <th>ชื่อผู้ใช้</th>
                <th>ชื่อหนังสือ</th>
                <th>จำนวนวันเกิน</th>
                <th>ค่าปรับ (บาท)</th>
                <th>สถานะ</th>
                <th>วันที่ออกค่าปรับ</th>
              </tr>
            </thead>
            <tbody>
              @foreach($fines as $fine)
                <tr>
                  <td>{{ $loop->iteration + ($fines->currentPage()-1)*$fines->perPage() }}</td>
                  <td>{{ $fine->user->name ?? '-' }}</td>
                  <td class="fw-semibold text-start">{{ $fine->loan->book->title ?? '-' }}</td>
                  <td>{{ $fine->days_overdue ?? '-' }}</td>
                  <td class="fw-semibold text-danger">{{ number_format($fine->amount, 2) }}</td>
                  <td>
                    @if($fine->status === 'unpaid')
                      <span class="badge bg-warning">ค้างชำระ</span>
                    @else
                      <span class="badge bg-success">ชำระแล้ว</span>
                    @endif
                  </td>
                  <td>{{ $fine->created_at->format('d/m/Y H:i') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
          {{ $fines->links() }}
        </div>
      @else
        <p class="text-muted mb-0">ไม่มีข้อมูลค่าปรับในระบบ</p>
      @endif
    </div>
  </div>
</div>
@endsection
