{{-- @extends('layouts.app')

@section('content')
<h3 class="page-heading mb-4">💰 รายการค่าปรับทั้งหมด</h3>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <table class="table table-hover align-middle text-center">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>ผู้ใช้</th>
          <th>หนังสือ</th>
          <th>จำนวน</th>
          <th>สถานะ</th>
          <th>จัดการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($fines as $f)
        <tr>
          <td>{{ $f->id }}</td>
          <td>{{ $f->user->name ?? '-' }}</td>
          <td class="text-start">{{ $f->loan->book->title ?? '-' }}</td>
          <td>{{ number_format($f->amount) }} ฿</td>
          <td>
            @if($f->status === 'paid')
              <span class="badge bg-success">Paid</span>
            @else
              <span class="badge bg-danger">Unpaid</span>
            @endif
          </td>
          <td>
            @if($f->status === 'unpaid')
              <form method="POST" action="{{ route('admin.fines.paid', $f->id) }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-success">Mark as Paid</button>
              </form>
            @else
              <span class="text-muted">-</span>
            @endif
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-muted py-3">ไม่มีข้อมูล</td></tr>
        @endforelse
      </tbody>
    </table>
    {{ $fines->links() }}
  </div>
</div>
@endsection

 --}}
