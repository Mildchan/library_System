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

  /* ===== TABLE ===== */
  .table {
    border-collapse: separate;
    border-spacing: 0 10px;
  }

  .table thead th {
    background: #fff;
    color: #000; /* สีดำเหมือนที่ขอ */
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
  .badge.bg-success {
    background-color: rgba(40, 167, 69, 0.15) !important;
    color: #1a7a36 !important;
    border: 1px solid rgba(40, 167, 69, 0.3);
  }
  .badge.bg-danger {
    background-color: rgba(211, 47, 47, 0.15) !important;
    color: #a00014 !important;
    border: 1px solid rgba(211, 47, 47, 0.3);
  }

  /* ===== BUTTON ===== */
  .btn-outline-primary {
    border: 2px solid var(--tni-red);
    color: var(--tni-red);
    font-weight: 600;
    border-radius: 8px;
    transition: all .25s ease;
  }
  .btn-outline-primary:hover {
    background-color: var(--tni-red);
    color: #fff;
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
    <h1>ค่าปรับของฉัน</h1>
    <span>(My Fines)</span>
  </div>
</section>

<div class="container mb-5" style="max-width: 1100px;">

  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle text-center">
          <thead>
            <tr>
              <th>ลำดับ</th>
              <th>ชื่อหนังสือ</th>
              <th>จำนวนเงิน (บาท)</th>
              <th>สถานะ</th>
              <th>ดำเนินการ</th>
            </tr>
          </thead>
          <tbody>
            @forelse($fines as $f)
              <tr>
                <td>{{ $f->id }}</td>
                <td class="fw-semibold text-start">{{ $f->loan->book->title ?? '-' }}</td>
                <td class="fw-semibold text-danger">{{ number_format($f->amount, 2) }}</td>
                <td>
                  @if($f->status == 'paid')
                    <span class="badge bg-success">ชำระแล้ว</span>
                  @else
                    <span class="badge bg-danger">ค้างชำระ</span>
                  @endif
                </td>
                <td>
                  @if($f->status == 'unpaid')
                    <form method="POST" action="{{ route('fines.pay', $f->id) }}" class="d-inline pay-form">
                      @csrf
                      <button type="button" class="btn btn-outline-primary btn-sm btn-pay">ชำระ</button>
                    </form>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted py-4">ไม่มีข้อมูลค่าปรับ</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-center mt-4">
        {{ $fines->links() }}
      </div>
    </div>
  </div>
</div>
@endsection


@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.btn-pay').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      const form = btn.closest('form');
      Swal.fire({
        title: 'ยืนยันการชำระค่าปรับ?',
        text: 'ระบบจะอัปเดตสถานะเป็น “ชำระแล้ว”',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ยกเลิก',
        confirmButtonColor: '#d32f2f',
        cancelButtonColor: '#6c757d'
      }).then(result => { if(result.isConfirmed) form.submit(); });
    });
  });

  @if(session('ok'))
    Swal.fire({ icon:'success', title:'สำเร็จ', text:'{{ session('ok') }}', showConfirmButton:false, timer:1800 });
  @endif
  @if(session('error'))
    Swal.fire({ icon:'error', title:'เกิดข้อผิดพลาด', text:'{{ session('error') }}', confirmButtonColor:'#d32f2f' });
  @endif
});
</script>
@endsection
