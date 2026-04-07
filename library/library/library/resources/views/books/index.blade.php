@extends('layouts.app')

@section('content')
  <h3 class="page-title">หนังสือทั้งหมด <span>(Books)</span></h3>

  <div class="row g-4">
    @forelse($books as $b)
      <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100 p-3">
          <div class="card-body text-center d-flex flex-column">
            <h5 class="fw-semibold mb-1 text-primary">{{ $b->title }}</h5>
            <p class="text-muted small mb-1">{{ $b->author }}</p>
            <p class="small mb-1">หมวดหมู่: {{ $b->category }}</p>
            <p class="small mb-2">Available: <b>{{ $b->available_copies }}</b> / {{ $b->total_copies }}</p>

            <div class="mt-auto">
              <a href="{{ route('books.show', $b->id) }}" class="btn btn-outline-primary w-100">
                ดูรายละเอียด
              </a>
            </div>
          </div>
        </div>
      </div>
    @empty
      <p class="text-center text-muted">ไม่มีหนังสือในระบบ</p>
    @endforelse
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $books->links() }}
  </div>
@endsection


