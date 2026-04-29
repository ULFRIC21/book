<?php

namespace App\Http\Controllers;

use App\Models\AdminLog;
use App\Models\Author;
use App\Models\Book;
use App\Models\Review;

class AdminController extends Controller
{
    public function index()
    {
        $books = Book::query()->with(['authors'])->withCount('reviews')->latest()->paginate(15, ['*'], 'books_page');
        $authors = Author::query()->orderBy('name')->paginate(15, ['*'], 'authors_page');
        $reviews = Review::query()->with(['book', 'user'])->latest()->paginate(15, ['*'], 'reviews_page');
        $logs = AdminLog::query()->with('user')->latest()->paginate(20, ['*'], 'logs_page');

        return view('admin.index', compact('books', 'authors', 'reviews', 'logs'));
    }
}
