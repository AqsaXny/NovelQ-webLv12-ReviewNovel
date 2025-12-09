@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <img src="{{ $book->cover_url }}" class="card-img-top" alt="{{ $book->title }}"
             style="object-fit: contain; height: 320px; background:#f8f9fa; padding:8px;">
        <div class="card-body">
          <h3 class="h5 mb-1">{{ $book->title }}</h3>
          <p class="text-muted mb-2">oleh {{ $book->author }}</p>
          <div class="mb-3">
            <span class="badge bg-info text-dark">👍 {{ $avgRating ?: '—' }}</span>
            <small class="text-muted">({{ $book->reviews->count() }} review)</small>
          </div>

          @if ($myReview )
          <a href="{{ route('reviews.edit', $myReview) }}" class="btn btn-coffee w-100">Edit Review Saya</a>
          <br>
          <br>
          <a href="{{ route('reviews.create' , $book) }}" class="btn btn-outline-secondary w-100">Tulis Review</a>
          @else
          <br>
          <a href="{{ route('reviews.create' , $book) }}" class="btn btn-outline-secondary w-100">Tulis Review</a>
          @endif
        </div>
      </div>
    </div>
     <div class="col-md-8">
      <h4 class="mb-3">Semua Review</h4>
      @forelse ($book->reviews as $rev)
        <div class="border rounded p-3 mb-3">
          <div class="d-flex justify-content-between align-items-center">
            <strong>⭐ {{ $rev->rating }}</strong>
            <small class="text-muted">
              {{ $rev->created_at->diffForHumans() }}
              @if($rev->user) · oleh {{ $rev->user->name }} @endif
            </small>
          </div>
          <p class="mb-0 mt-2">{{ $rev->review_text }}</p>
        </div>
      @empty
        <div class="alert alert-info">Belum ada review untuk buku ini.</div>
      @endforelse
    </div>
  </div>
@endsection