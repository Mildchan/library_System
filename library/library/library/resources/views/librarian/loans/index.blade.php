@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="fw-bold text-danger mb-3">รายการยืม–คืนหนังสือ</h3>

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

  <table class="table table-bordered align-middle">
    <thead class="table-danger text-center">
      <tr>
        <th>#</th>
        <th>ชื่อผู้ยืม</th>
        <th>ชื่อหนังสือ</th>
        <th>วันที่ยืม</th>
        <th>กำหนดคืน</th>
        <th>วันที่คืน</th>
        <th>สถานะ</th>
      </tr>
    </thead>
    <tbody>
      @foreach($loans as $l)
      <tr>
        {{-- ลำดับ 1..N ต่อเนื่องตามหน้า --}}
        <td class="text-center">{{ $loans->firstItem() + $loop->index }}</td>

        <td>{{ $l->user->name ?? '-' }}</td>
        <td>{{ $l->book->title ?? '-' }}</td>
        <td>{{ $fmt($l->borrowed_at) }}</td>
        <td>{{ $fmt($l->due_at) }}</td>
        <td>{{ $fmt($l->returned_at) }}</td>
        <td>
          @if($l->status === 'borrowed')
            <span class="badge bg-warning text-dark">กำลังยืม</span>
          @elseif($l->status === 'returned')
            <span class="badge bg-success">คืนแล้ว</span>
          @elseif($l->status === 'overdue')
            <span class="badge bg-danger">เกินกำหนด</span>
          @else
            <span class="badge bg-secondary">{{ $l->status ?? '-' }}</span>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <div class="mt-3">
    {{ $loans->links() }}
  </div>
</div>
@endsection
