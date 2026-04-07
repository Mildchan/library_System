@extends('layouts.app')

@section('content')
<div class="container">
  <h3 class="page-title">Reservations <span>Management</span></h3>

  @if($reservations->count())
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Book</th>
            <th>User</th>
            <th>Date Reserved</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($reservations as $r)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $r->book->title ?? '-' }}</td>
              <td>{{ $r->user->name ?? '-' }}</td>
              <td>{{ $r->created_at->format('d/m/Y H:i') }}</td>
              <td>{{ ucfirst($r->status ?? 'Pending') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $reservations->links() }}
    </div>
  @else
    <div class="alert alert-info">ยังไม่มีข้อมูลการจองหนังสือ</div>
  @endif
</div>
@endsection
