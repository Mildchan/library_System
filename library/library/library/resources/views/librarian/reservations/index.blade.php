@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="page-title">📘 รายการ <span>การจองหนังสือ</span></h3>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @elseif(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="card shadow-sm">
    <div class="card-body">
      @if($reservations->count())
        <div class="table-responsive">
          <table class="table table-bordered align-middle">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>ชื่อหนังสือ</th>
                <th>ผู้จอง</th>
                <th class="text-center">ลำดับคิว</th>
                <th>สถานะ</th>
                <th>วันที่จอง</th>
                <th class="text-center">จัดการ</th>
              </tr>
            </thead>
            <tbody>
              @foreach($reservations as $r)
                @php
                  // ต้องมี local scopes ในโมเดล Reservation ตามที่คุณใช้อยู่
                  // forBook(), pending(), orderForQueue()
                  $firstPendingId = \App\Models\Reservation::forBook($r->book_id)
                    ->pending()->orderForQueue()->value('id');
                  $isFirstPending = $firstPendingId === $r->id;
                @endphp
                <tr>
                  <td>{{ $loop->iteration + ($reservations->currentPage()-1)*$reservations->perPage() }}</td>
                  <td>{{ $r->book->title ?? '-' }}</td>
                  <td>{{ $r->user->name ?? '-' }}</td>
                  <td class="text-center">{{ $r->queue_no ?? '-' }}</td>
                  <td>
                    @switch($r->status)
                      @case('pending')  <span class="badge bg-warning text-dark">รอคิว</span> @break
                      @case('ready')    <span class="badge bg-success">พร้อมรับ</span> @break
                      @case('cancelled')<span class="badge bg-secondary">ยกเลิก</span> @break
                      @case('completed')<span class="badge bg-primary">รับไปแล้ว</span> @break
                      @default          <span class="badge bg-light text-dark">{{ $r->status }}</span>
                    @endswitch
                  </td>
                  <td>{{ optional($r->reserved_at ?? $r->created_at)->format('d/m/Y H:i') }}</td>
                  <td class="text-center">
                    @if($r->status === 'pending' && $isFirstPending)
                      <form method="POST" action="{{ route('librarian.reservations.approve', $r->id) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-success"
                          onclick="return confirm('ยืนยันอนุมัติคิวนี้ให้พร้อมรับ?')">
                          อนุมัติ
                        </button>
                      </form>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
          {{ $reservations->links() }}
        </div>
      @else
        <p class="text-muted mb-0">ไม่มีข้อมูลการจองในระบบ</p>
      @endif
    </div>
  </div>
</div>
@endsection
