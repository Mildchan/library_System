{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mt-4">

  {{-- ===== Header (Librarian) ===== --}}
  <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-2 mb-3">
    <div>
      <h2 class="fw-bold mb-1" style="letter-spacing:.2px;">แดชบอร์ดบรรณารักษ์</h2>
      <div class="text-muted small">อัปเดตล่าสุด: {{ now()->format('d/m/Y H:i') }}</div>
    </div>
    <div class="d-flex align-items-center gap-2">
      <span class="badge rounded-pill bg-light text-dark border">Librarian • บรรณารักษ์</span>
    </div>
  </div>

  {{-- ===== KPI Cards ===== --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="card stat-card h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="stat-icon bg-primary-subtle text-primary">📚</div>
          <div class="stat-label">จำนวนหนังสือทั้งหมด</div>
          <div class="stat-value">{{ number_format($booksCount) }}</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stat-card h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="stat-icon bg-success-subtle text-success">👥</div>
          <div class="stat-label">สมาชิกที่ลงทะเบียน</div>
          <div class="stat-value">{{ number_format($usersCount) }}</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stat-card h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="stat-icon bg-warning-subtle text-warning">📖</div>
          <div class="stat-label">รายการที่กำลังยืม</div>
          <div class="stat-value">{{ number_format($loansActive) }}</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stat-card h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="stat-icon bg-info-subtle text-info">✅</div>
          <div class="stat-label">รายการที่คืนแล้ว</div>
          <div class="stat-value">{{ number_format($loansReturned) }}</div>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Fines (สำหรับบรรณารักษ์) ===== --}}
  <div class="row mb-4">
    <div class="col-lg-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <h5 class="fw-bold mb-0">ยอดค่าปรับรวม</h5>
            <span class="text-danger-emphasis">💸</span>
          </div>
          <div class="display-6 fw-semibold">
            {{ number_format($finesTotal, 2) }} <span class="fs-5">บาท</span>
          </div>
          <div class="text-muted small">*รวมค่าปรับที่บันทึกในระบบทั้งหมด</div>
        </div>
      </div>
    </div>

    {{-- ===== Chart (สถิติการยืมย้อนหลัง) ===== --}}
    <div class="col-lg-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h5 class="fw-bold mb-0">สถิติการยืมย้อนหลัง 6 เดือน</h5>
            <div class="btn-group btn-group-sm" role="group" aria-label="Chart type">
              <button class="btn btn-outline-secondary active" data-chart-type="bar">Bar</button>
              <button class="btn btn-outline-secondary" data-chart-type="line">Line</button>
            </div>
          </div>
          <div class="ratio ratio-21x9">
            <canvas id="loanChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Top Books (สำหรับบรรณารักษ์) ===== --}}
  @php $maxTotal = max(1, (int)($topBooks->max('total') ?? 1)); @endphp
  <div class="card shadow-sm border-0">
    <div class="card-body">
      <h5 class="fw-bold mb-3">หนังสือยอดนิยม (ถูกยืมมากที่สุด)</h5>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width:84px" class="text-center">ลำดับ</th>
              <th>ชื่อหนังสือ</th>
              <th style="width:220px" class="text-center">จำนวนครั้งที่ยืม</th>
            </tr>
          </thead>
          <tbody>
            @forelse($topBooks as $i => $row)
              @php
                $title = $row->book->title ?? '-';
                $total = (int)($row->total ?? 0);
                $pct   = round(($total / $maxTotal) * 100);
              @endphp
              <tr>
                <td class="text-center">
                  <span class="rank-circle">{{ $i+1 }}</span>
                </td>
                <td class="fw-semibold">{{ $title }}</td>
                <td class="text-center">
                  <div class="progress progress-thin mb-1">
                    <div class="progress-bar bg-danger" style="width: {{ $pct }}%"></div>
                  </div>
                  <span class="badge rounded-pill bg-outline-danger">{{ number_format($total) }}</span>
                </td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-center text-muted py-4">ยังไม่มีข้อมูลการยืม</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

{{-- ===== Styles (clean / no-gradient) ===== --}}
<style>
  .stat-card .stat-icon{
    width: 52px; height: 52px; border-radius: 12px;
    display:flex; align-items:center; justify-content:center;
    font-size: 1.25rem; margin-bottom: 6px;
  }
  .stat-card .stat-label{ color:#5c6b7a; font-weight:600; letter-spacing:.2px; }
  .stat-card .stat-value{ font-size: 1.9rem; font-weight: 800; color:#0f294d; }

  .rank-circle{
    display:inline-flex; align-items:center; justify-content:center;
    width:36px; height:36px; border-radius:999px;
    background:#f1f3f5; color:#0f294d; font-weight:700;
  }
  .progress-thin{ height:8px; background:#eff2f6; border-radius:999px; }
  .bg-outline-danger{
    color:#d00000; background:rgba(208,0,0,.08); border:1px solid rgba(208,0,0,.22);
  }
  .ratio-21x9{ --bs-aspect-ratio: 42.857%; }
</style>

{{-- ===== Chart.js (solid colors, switchable type) ===== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function(){
  const ctx = document.getElementById('loanChart').getContext('2d');
  const labels = @json($monthly->pluck('month'));
  const data   = @json($monthly->pluck('total'));

  let chartType = 'bar';
  const chart = new Chart(ctx, {
    type: chartType,
    data: {
      labels,
      datasets: [{
        label: 'จำนวนการยืม',
        data,
        backgroundColor: 'rgba(208,0,0,0.9)',
        borderColor: 'rgba(208,0,0,1)',
        borderWidth: 2,
        tension: 0.25,
        pointRadius: 3,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display:false },
        tooltip: {
          backgroundColor:'#0f294d',
          titleFont:{ size:13, weight:'700' },
          bodyFont:{ size:12 },
          callbacks:{ label: c => ` ${c.dataset.label}: ${Number(c.raw).toLocaleString()} ครั้ง` }
        }
      },
      scales: {
        x: { grid:{ display:false }, ticks:{ font:{ weight:'600' } } },
        y: { beginAtZero:true, grid:{ color:'rgba(0,0,0,.06)' }, ticks:{ precision:0 } }
      }
    }
  });

  // Switch chart type
  document.querySelectorAll('[data-chart-type]').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      document.querySelectorAll('[data-chart-type]').forEach(b=>b.classList.remove('active'));
      btn.classList.add('active');
      chart.config.type = btn.dataset.chartType;
      chart.update();
    });
  });
})();
</script>
@endsection
