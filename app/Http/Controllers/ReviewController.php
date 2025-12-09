<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function create(Book $book)
    {
        return view('reviews.create');
    }

    public function store(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title'       => ['required','max:255'],
            'author'      => ['required','max:255'],
            'rating'      => ['required', 'integer', Rule::in([1, 2, 3, 4, 5])],
            'review_text' => ['required', 'string', 'min:10'],
            'cover_image' => ['nullable', 'url'],
        ], [
            'title.required' => 'Judul wajib diisi.',
            'author.required' => 'Nama penulis wajib diisi.',
            'rating.required' => 'Rating wajib diisi.',
            'rating.in' => 'Rating harus 1 sampai 5.',
            'review_text.required' => 'Isi review wajib diisi.',
            'review_text.min' => 'Isi review minimal 10 karakter.',
            'cover_image.url' => 'Cover image harus berupa URL yang valid.',
        ]);

        $book = Book::firstOrCreate(
            ['title' => $validated['title'], 'author' => $validated['author']],
            ['cover_image' => $validated['cover_image'] ?? null]
        );

    

        Review::create([
            'book_id'     => $book->id,
            'rating'      => $validated['rating'],
            'review_text' => $validated['review_text'],
        ]);

        return redirect()->route('reviews.preview', $book)->with('success','Review berhasil disimpan!');
    }

    public function preview(Book $book)
    {
        // untuk ngeload relasi reviews beserta user-nya
        $book->load(['reviews.user']);

        $avgRating = round((float) $book->reviews()->avg('rating'), 1);

        $myReview = $book->reviews()->first();

        return view('reviews.preview', compact('book', 'avgRating', 'myReview'));
    }


    public function edit(Review $review)
    {

        $review->load('book');
        return view('reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', Rule::in([1, 2, 3, 4, 5])],
            'review_text' => ['required', 'string'],
        ]);

        $review->update($validated);
        return redirect()->route('reviews.preview', $review->book)
            ->with('success', 'Review berhasil di perbarui');
    }

    public function destroy(Review $review)
    {
        $book = $review->book;
        $review->delete();
        return redirect()
            ->route('reviews.preview', $book)->with('success', 'Review berhasil dihapus');
    }

    public function search(Request $request){
        $query = $request-> input('query');
        $book = Book::where('title','like','%'.$query.'%')
        ->orWhere('author','like','%'.$query.'%')
        ->paginate(12);

        return view('home', ['books' => $book]);
    }
}
