@extends('layouts.app')

@section('content')
  <section class="hero p-5 rounded-3 mb-5">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <h1 class="display-6 fw-bold mb-2">Temukan Novel Terbaik</h1>
        <p class="text-muted mb-4">
          Lorem ipsum belum tau diisi apah*200
        </p>
        <a href="{{ route('reviews.create') }}" class="btn btn-coffee btn-lg">
          Ayo Mulai Review
        </a>
      </div>
      <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
        <img src="/img/Novelq.svg" class="img-fluid rounded" alt="NovelQ Hero">
      </div>
    </div>
  </section>

  <section class="mb-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h2 class="h4 mb-0">Novel Rating Tertinggi</h2>
      <small class="text-muted">Urut berdasarkan rata-rata rating</small>
    </div>

    @if ($books->isEmpty())
      <div class="alert alert-info">Belum ada buku yang direview. Yuk mulai dengan menulis review pertamamu!</div>
    @endif

    <div class="row g-4">
      @foreach ($books as $book)
        <div class="col-6 col-md-4 col-lg-3">
          <div class="card h-100 book-card shadow-sm">
            <img
              src="{{ $book->cover_url ?: 'https://placehold.co/150x220?text=No+Cover' }}"
              class="card-img-top"
              alt="{{ $book->title }}"
            >
            <div class="card-body d-flex flex-column">
              <h5 class="card-title mb-1" title="{{ $book->title }}">{{ \Illuminate\Support\Str::limit($book->title, 40) }}</h5>
              <p class="card-text text-muted mb-2">{{ \Illuminate\Support\Str::limit($book->author, 40) }}</p>

              @php
                $avg = $book->reviews_avg_rating ? number_format($book->reviews_avg_rating, 1) : '—';
                $count = $book->reviews()->count();
              @endphp
              <div class="mt-auto">
                <span class="badge bg-warning text-dark">⭐ {{ $avg }}</span>
                <small class="text-muted">({{ $count }} review)</small>
                <br>
                <br>
                <a class="btn btn-sm btn-warning" href="{{ route('reviews.preview', $book) }}"><i class="fas fa-edit"></i>Full Preview</a>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </section>
@endsection
