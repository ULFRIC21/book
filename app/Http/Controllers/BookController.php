<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ChapterComment;
use App\Models\Review;
use App\Http\Controllers\PageController;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        $books = Book::query()
            ->with(['authors', 'genres'])
            ->withCount(['chapters', 'reviews'])
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where('title', 'like', '%' . $query . '%')
                    ->orWhere('isbn', 'like', '%' . $query . '%');
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $featuredBooks = Book::query()
            ->with(['authors', 'genres'])
            ->withCount(['chapters', 'reviews'])
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $recentReviews = Review::query()
            ->with(['user', 'book'])
            ->latest()
            ->limit(3)
            ->get();

        $recentComments = ChapterComment::query()
            ->with(['user', 'chapter.book'])
            ->latest()
            ->limit(4)
            ->get();

        return view('books.index', [
            'books' => $books,
            'q' => $query,
            'featuredBooks' => $featuredBooks,
            'recentReviews' => $recentReviews,
            'recentComments' => $recentComments,
            'footerPages' => PageController::pages(),
        ]);
    }

    public function show(Book $book)
    {
        $book->load([
            'authors',
            'genres',
            'chapters' => function ($builder) {
                $builder->where('is_published', true);
            },
            'reviews.user',
        ]);

        return view('books.show', [
            'book' => $book,
            'footerPages' => PageController::pages(),
        ]);
    }
}
