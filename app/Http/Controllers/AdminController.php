<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;

class AdminController extends Controller
{
    public function index()
    {
        $books = Book::query()->with(['authors'])->withCount('reviews')->latest()->paginate(20, ['*'], 'books_page');
        $reviews = Review::query()->with(['book', 'user'])->latest()->paginate(20, ['*'], 'reviews_page');

        return view('admin.index', compact('books', 'reviews'));
    }

    public function destroyBook(Book $book)
    {
        $book->delete();

        return redirect()->route('admin.index')->with('status', 'Книга удалена.');
    }

    public function destroyReview(Review $review)
    {
        $review->delete();

        return redirect()->route('admin.index')->with('status', 'Рецензия удалена.');
    }
}

