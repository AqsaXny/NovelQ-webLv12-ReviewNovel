@extends('layouts.app')

@section('content')
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h1 class="h4 mb-3">Edit Review</h1>
          <p class="text-muted mb-4">
            {{ $review->book->title }} — {{ $review->book->author }}
          </p>

          @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif

          @if ($errors->any())
            <div class="alert alert-danger">
              <div class="fw-semibold mb-2">Periksa kembali input berikut:</div>
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('reviews.update', $review) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <label for="rating" class="form-label">Rating</label>
              <select id="rating" name="rating" class="form-select @error('rating') is-invalid @enderror" required>
                @for ($i = 1; $i <= 5; $i++)
                  <option value="{{ $i }}" @selected(old('rating', $review->rating) == $i)>{{ $i }}</option>
                @endfor
              </select>
              @error('rating')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label for="review_text" class="form-label">Isi Review</label>
              <textarea id="review_text" name="review_text" rows="6" class="form-control @error('review_text') is-invalid @enderror" required>{{ old('review_text', $review->review_text) }}</textarea>
              @error('review_text')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="d-flex gap-2">
              <a href="{{ route('reviews.preview', $review->book) }}" class="btn btn-outline-secondary">Batal</a>

              
              
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
          </form>
          <form action="{{ route('reviews.delete', $review) }}" method="POST" class="text-center mt-3">
                @csrf
                @method('delete')

                <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash-alt"></i> Hapus
                </button>
              </form>
        </div>
      </div>
    </div>
  </div>
@endsection
