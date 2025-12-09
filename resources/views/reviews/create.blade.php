@extends('layouts.app')

@section('content')
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h1 class="h4 mb-3">Tulis Review Baru</h1>
          <p class="text-muted mb-4">Bagikan pendapatmu tentang buku yang kamu baca</p>

          @if ($errors->any())
            <div class="alert alert-danger">
              <div class="fw-semibold mb-2">Periksa kembali input berikut</div>
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('reviews.store') }}">
            @csrf

            <div class="mb-3">
              <label for="title" class="form-label">Judul Buku</label>
              <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
              @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="author" class="form-label">Penulis</label>
              <input type="text" class="form-control @error('author') is-invalid @enderror" id="author" name="author" value="{{ old('author') }}" required>
              @error('author')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="cover_image" class="form-label">URL Cover Gambar</label>
              <input type="url" class="form-control @error('cover_image') is-invalid @enderror" id="cover_image" name="cover_image" value="{{ old('cover_image') }}" placeholder="https://...">
              @error('cover_image')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="rating" class="form-label">Rating</label>
              <select id="rating" name="rating" class="form-select @error('rating') is-invalid @enderror" required>
                <option value="" hidden>Pilih rating</option>
                @for ($i = 1; $i <= 5; $i++)
                  <option value="{{ $i }}" @selected(old('rating') == $i)>{{ $i }}</option>
                @endfor
              </select>
              @error('rating')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label for="review_text" class="form-label">Isi Review</label>
              <textarea id="review_text" name="review_text" rows="6" class="form-control @error('review_text') is-invalid @enderror" required>{{ old('review_text') }}</textarea>
              @error('review_text')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="d-flex gap-2">
              <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
              <button type="submit" class="btn btn-primary">Submit Review</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
