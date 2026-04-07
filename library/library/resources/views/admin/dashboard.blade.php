@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-light: #0074cc;
    --tni-gray: #6b7280;
    --tni-bg: #f5f7fa;
    --tni-red: #d32f2f;
  }

  body { background: var(--tni-bg); }

  /* ===== HERO CARD HEADER (ขนาดเท่าหนังสือทั้งหมด) ===== */
  .hero-card {
    background: #fff;
    border-radius: 20px;
    border-top: 8px solid var(--tni-blue);
    text-align: center;
    padding: 60px 0 70px; /* ← ปรับให้พอดีแนว Flat White */
    margin: 50px auto;
    max-width: 1100px;     /* ← ให้เท่ากับขนาด hero เดิม */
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

  /* ===== KPI CARDS GRID ===== */
  .kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
    margin-bottom: 50px;
  }

  .stat-card {
    background: #fff;
    border: none;
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    text-align: center;
    padding: 28px 15px 26px;
    transition: all .25s;
  }

  .stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
  }

  .stat-icon {
    width: 60px; height: 60px;
    border-radius: 50%;
    background: rgba(0,64,160,0.1);
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem;
    color: var(--tni-blue);
    margin: 0 auto 10px;
  }

  .stat-label { color: var(--tni-gray); font-weight: 600; margin-bottom: .3rem; }
  .stat-value { color: var(--tni-blue); font-size: 1.8rem; font-weight: 800; }

  /* ===== CARD BASE ===== */
  .card {
    border-radius: 20px;
    border: none;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  }

  .card-body h5 { color: var(--tni-blue); font-weight: 700; }

  /* ===== CHART BUTTONS ===== */
  .chart-btns {
    display: flex; align-items: center; gap: 10px;
  }

  .chart-btns .btn {
    border-radius: 12px !important;
    font-weight: 600;
    padding: 6px 18px;
    background: #fff;
    border: 1.8px solid #cfd5e1;
    color: var(--tni-blue);
    transition: all .25s;
    box-shadow: 0 3px 6px rgba(0,0,0,0.05);
  }

  .chart-btns .btn:hover {
    border-color: var(--tni-blue-light);
    color: var(--tni-blue-light);
    transform: translateY(-1px);
  }

  .chart-btns .btn.active {
    background: var(--tni-blue);
    color: #fff;
    border-color: var(--tni-blue);
    box-shadow: 0 4px 8px rgba(0,64,160,0.2);
  }

  /* ===== TABLE ===== */
  .progress-thin { height:8px; background:#eff2f6; border-radius:999px; }

  .bg-outline-danger {
    color:var(--tni-red);
    background:rgba(211,47,47,.08);
    border:1px solid rgba(211,47,47,.22);
  }

  .rank-circle {
    display:inline-flex; align-items:center; justify-content:center;
    width:36px; height:36px; border-radius:50%;
    background:var(--tni-bg); color:var(--tni-blue); font-weight:700;
  }

  .ratio-21x9 { --bs-aspect-ratio:42.857%; }
</style>
@endsection

@section('content')

<div class="container">
  {{-- HERO HEADER (TNI White Style) --}}
  <div class="hero-card">
    <h1>ภาพรวมระบบห้องสมุด</h1>
    <span>(Admin Dashboard)</span>
  </div>

  {{-- KPI GRID --}}
  <div class="kpi-grid">
    <div class="stat-card">
      <div class="stat-icon">📚</div>
      <div class="stat-label">จำนวนหนังสือ</div>
      <div class="stat-value">{{ number_format($booksCount) }}</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">👥</div>
      <div class="stat-label">สมาชิกทั้งหมด</div>
      <div class="stat-value">{{ number_format($usersCount) }}</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📖</div>
      <div class="stat-label">กำลังยืม</div>
      <div class="stat-value">{{ number_format($loansActive) }}</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">✅</div>
      <div class="stat-label">คืนแล้ว</div>
      <div class="stat-value">{{ number_format($loansReturned) }}</div>
    </div>
  </div>

  {{-- FINES + CHART --}}
  <div class="row g-4 mb-4">
    <div class="col-lg-6">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h5 class="fw-bold mb-0">ค่าปรับรวม</h5>
          </div>
          <div class="display-6 fw-semibold text-danger">
            {{ number_format($finesTotal, 2) }} <span class="fs-5 text-dark">บาท</span>
          </div>
          <div class="text-muted small">*รวมจากทุกรายการที่บันทึกแล้ว</div>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <h5 class="fw-bold mb-0">สถิติการยืมย้อนหลัง 6 เดือน</h5>
            <div class="chart-btns">
              <button class="btn active" data-chart-type="bar">Bar</button>
              <button class="btn" data-chart-type="line">Line</button>
            </div>
          </div>
          <div class="ratio ratio-21x9">
            <canvas id="loanChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- TOP BOOKS --}}
  @php $maxTotal = max(1, (int)($topBooks->max('total') ?? 1)); @endphp
  <div class="card mb-5">
    <div class="card-body">
      <h5 class="fw-bold mb-3">หนังสือที่ถูกยืมมากที่สุด</h5>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="text-center" style="width:84px">ลำดับ</th>
              <th>ชื่อหนังสือ</th>
              <th class="text-center" style="width:220px">จำนวนครั้งที่ยืม</th>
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
                <td class="text-center"><span class="rank-circle">{{ $i+1 }}</span></td>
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

{{-- Chart.js --}}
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
        backgroundColor: 'rgba(0,64,160,0.9)',
        borderColor: 'rgba(0,64,160,1)',
        borderWidth: 2,
        tension: 0.3,
        pointRadius: 3,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display:false } },
      scales: {
        x: { grid:{ display:false } },
        y: { beginAtZero:true, grid:{ color:'rgba(0,0,0,.06)' }, ticks:{ precision:0 } }
      }
    }
  });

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






