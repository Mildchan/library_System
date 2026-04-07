@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="page-title">เพิ่มหนังสือ <span>(Librarian)</span></h3>

  <div class="card shadow-sm border-0">
    <div class="card-body">
      <form method="POST" action="{{ route('librarian.books.store') }}" novalidate>
        @csrf
        @include('librarian.books._form', ['mode' => 'create'])
        <div class="mt-3 d-flex gap-2">
          <button class="btn btn-primary">บันทึก</button>
          <a href="{{ route('librarian.books.index') }}" class="btn btn-outline-secondary">ย้อนกลับ</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
