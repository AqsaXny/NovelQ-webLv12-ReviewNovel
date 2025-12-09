<?php

namespace App\Http\Controllers;

use App\Models\Book;

class HomeController extends Controller
{
    public function index()
    {
        $books = Book::withAvg('reviews', 'rating')
            ->orderByDesc('reviews_avg_rating')
            ->orderBy('title')
            ->get();

        return view('home', compact('books'));
    }

    // public function genre(Book $book):{

    // }
    
}
