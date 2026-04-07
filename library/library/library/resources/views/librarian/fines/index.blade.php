@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="page-title">💰 รายการ <span>ค่าปรับหนังสือ</span></h3>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @elseif(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="card shadow-sm">
    <div class="card-body">
      @if($fines->count())
        <div class="table-responsive">
          <table class="table table-bordered align-middle">
            <thead class="table-dark">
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
                  <td>{{ $fine->loan->book->title ?? '-' }}</td>
                  <td>{{ $fine->days_overdue ?? '-' }}</td>
                  <td>{{ number_format($fine->amount, 2) }}</td>
                  <td>
                    @if($fine->status === 'unpaid')
                      <span class="badge bg-warning text-dark">ค้างชำระ</span>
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

        <div class="d-flex justify-content-center mt-3">
          {{ $fines->links() }}
        </div>
      @else
        <p class="text-muted mb-0">ไม่มีข้อมูลค่าปรับ</p>
      @endif
    </div>
  </div>
</div>
@endsection
