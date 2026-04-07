@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-light: #0066cc;
    --tni-bg: #f6f8fb;
    --tni-dark: #1a1a1a;
  }

  body { background: var(--tni-bg); }

  /* ===== HERO BANNER ===== */
  .hero {
    background: #fff;
    border-top: 8px solid var(--tni-blue);
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    border-radius: 20px;
    text-align: center;
    padding: 60px 0 70px;
    margin-top: 50px;
    max-width: 1100px;
    margin-left: auto;
    margin-right: auto;
  }

  .hero h1 {
    font-size: 2.4rem;
    font-weight: 800;
    color: var(--tni-blue);
    margin-bottom: .25rem;
  }
  .hero span {
    color: #6c757d;
    font-size: 1rem;
  }

  /* ===== CONTENT ===== */
  .content-section {
    margin-top: 40px;
  }

  /* ===== BOOK CARD ===== */
  .book-card {
    border: none;
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    transition: all 0.25s ease;
    text-align: center;
    padding: 1.6rem 1rem;
    height: 100%;
  }

  .book-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  }

  .book-card h5 {
    font-weight: 700;
    color: var(--tni-blue);
    font-size: 1.05rem;
    margin-bottom: 0.4rem;
  }

  .book-card p {
    margin-bottom: 0.3rem;
    color: #333;
    font-size: 0.9rem;
  }

  /* ===== BUTTON ===== */
  .btn-view {
    background: var(--tni-blue);
    color: #fff;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    transition: all 0.25s ease;
    padding: 0.5rem 1.1rem;
  }

  .btn-view:hover {
    background: var(--tni-blue-light);
    transform: translateY(-2px);
  }

  /* ===== PAGINATION ===== */
  .pagination .page-item.active .page-link {
    background-color: var(--tni-blue);
    border-color: var(--tni-blue);
  }

  .pagination .page-link {
    color: var(--tni-blue);
    border-radius: 8px;
  }

  .pagination .page-link:hover {
    background-color: var(--tni-blue-light);
    color: #fff;
  }

</style>
@endsection

@section('content')

{{-- ===== Floating Hero ===== --}}
<section class="hero">
  <div class="container">
    <h1>หนังสือทั้งหมด</h1>
    <span>(All Books)</span>
  </div>
</section>

<div class="container content-section mb-5">
  <div class="row g-4 justify-content-center">
    @forelse($books as $b)
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="book-card d-flex flex-column justify-content-between">
          <div>
            <h5>{{ $b->title }}</h5>
            <p class="text-muted small">{{ $b->author }}</p>
            <p class="small text-secondary">หมวดหมู่: {{ $b->category }}</p>
            <p class="small">Available: <b>{{ $b->available_copies }}</b> / {{ $b->total_copies }}</p>
          </div>
          <a href="{{ route('books.show', $b->id) }}" class="btn btn-view mt-3">
            ดูรายละเอียด
          </a>
        </div>
      </div>
    @empty
      <div class="text-center text-muted py-5">ไม่มีหนังสือในระบบ</div>
    @endforelse
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $books->links() }}
  </div>
</div>
@endsection











