@extends('layouts.app')

@section('content')
<h3 class="page-title">รายงานสรุประบบ <span>(Reports)</span></h3>

{{-- ====== การ์ดสรุปสถิติ ====== --}}
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card shadow-sm border-0 text-center p-3">
      <h6 class="text-muted">จำนวนหนังสือทั้งหมด</h6>
      <h3 class="fw-bold text-primary">{{ $stats['books'] }}</h3>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm border-0 text-center p-3">
      <h6 class="text-muted">หนังสือที่ถูกยืมอยู่</h6>
      <h3 class="fw-bold text-danger">{{ $stats['borrowed'] }}</h3>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm border-0 text-center p-3">
      <h6 class="text-muted">จำนวนการจอง</h6>
      <h3 class="fw-bold text-success">{{ $stats['reservations'] }}</h3>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm border-0 text-center p-3">
      <h6 class="text-muted">ยอดค่าปรับทั้งหมด (บาท)</h6>
      <h3 class="fw-bold text-warning">{{ number_format($stats['fines'],0) }}</h3>
    </div>
  </div>
</div>

{{-- ====== ตารางรวมข้อมูลยืมคืน ====== --}}
<div class="card shadow-sm border-0">
  <div class="card-header bg-primary text-white fw-semibold text-center">
    รายการยืม–คืนทั้งหมด
  </div>
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-header text-center">
        <tr>
          <th>ลำดับ</th>
          <th>ชื่อหนังสือ</th>
          <th>ผู้ยืม</th>
          <th>วันที่ยืม</th>
          <th>กำหนดคืน</th>
          <th>วันที่คืน</th>
          <th>สถานะ</th>
          <th>ค่าปรับ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($loans as $loan)
          <tr class="text-center">
            <td>{{ $loan->id }}</td>
            <td>{{ $loan->book->title ?? '-' }}</td>
            <td>{{ $loan->user->name ?? '-' }}</td>
            <td>{{ optional($loan->borrowed_at)->format('d/m/Y') ?? '-' }}</td>
            <td>{{ optional($loan->due_at)->format('d/m/Y') ?? '-' }}</td>
            <td>{{ optional($loan->returned_at)->format('d/m/Y') ?? '-' }}</td>
            <td>
              @if($loan->status === 'borrowed')
                <span class="badge bg-warning text-dark">ยืมอยู่</span>
              @elseif($loan->status === 'returned')
                <span class="badge bg-success">คืนแล้ว</span>
              @elseif($loan->status === 'overdue')
                <span class="badge bg-danger">เกินกำหนด</span>
              @endif
            </td>
            <td>{{ $loan->fine_amount > 0 ? $loan->fine_amount.' ฿' : '-' }}</td>
          </tr>
        @empty
          <tr><td colspan="8" class="text-center text-muted py-4">ไม่มีข้อมูล</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">
  {{ $loans->links() }}
</div>
@endsection

@section('styles')
<style>
  .page-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    color: #0040a0;
    margin-top: 10px;
    margin-bottom: 25px;
  }
  .page-title span { color: #cc0000; }

  .table-header {
    background-color: #0040a0 !important;
    color: #fff !important;
  }
  table thead th {
    text-align: center !important;
    vertical-align: middle !important;
  }

  .card-header.bg-primary {
    background-color: #0040a0 !important;
  }
</style>
@endsection


