<?php

namespace App\Http\Controllers;

use App\Http\Controllers\PageController;
use App\Models\Book;
use App\Models\ChapterComment;
use App\Models\Genre;
use App\Models\Review;
use Illuminate\Http\Request;
class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $authorId = $request->query('author_id');
        $genreId = $request->query('genre_id');
        $year = $request->query('year');
        $hasReviews = $request->query('has_reviews');
        $priceMin = $request->query('price_min');
        $priceMax = $request->query('price_max');

        $booksQuery = Book::query()
            ->with(['authors', 'genres'])
            ->withCount([
                'reviews as approved_reviews_count' => function ($q) {
                    $q->where('status', Review::STATUS_APPROVED);
                },
                'chapters',
            ])
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($b) use ($query) {
                    $b->where('title', 'like', '%' . $query . '%')
                        ->orWhere('isbn', 'like', '%' . $query . '%')
                        ->orWhereHas('authors', function ($a) use ($query) {
                            $a->where('name', 'like', '%' . $query . '%');
                        });
                });
            })
            ->when($authorId, function ($builder) use ($authorId) {
                $builder->whereHas('authors', function ($a) use ($authorId) {
                    $a->where('authors.id', (int) $authorId);
                });
            })
            ->when($genreId, function ($builder) use ($genreId) {
                $builder->whereHas('genres', function ($g) use ($genreId) {
                    $g->where('genres.id', (int) $genreId);
                });
            })
            ->when($year, function ($builder) use ($year) {
                $builder->whereYear('published_at', (int) $year);
            })
            ->when($hasReviews === '1', function ($builder) {
                $builder->whereHas('reviews', function ($r) {
                    $r->where('status', Review::STATUS_APPROVED);
                });
            })
            ->when($hasReviews === '0', function ($builder) {
                $builder->whereDoesntHave('reviews', function ($r) {
                    $r->where('status', Review::STATUS_APPROVED);
                });
            })
            ->when($priceMin !== null && $priceMin !== '', function ($builder) use ($priceMin) {
                $builder->whereNotNull('price_cents')->where('price_cents', '>=', (int) $priceMin * 100);
            })
            ->when($priceMax !== null && $priceMax !== '', function ($builder) use ($priceMax) {
                $builder->whereNotNull('price_cents')->where('price_cents', '<=', (int) $priceMax * 100);
            });

        $books = $booksQuery
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $featuredBooks = Book::query()
            ->with(['authors', 'genres'])
            ->withCount([
                'reviews as approved_reviews_count' => function ($q) {
                    $q->where('status', Review::STATUS_APPROVED);
                },
                'chapters',
            ])
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $recentReviews = Review::query()
            ->approved()
            ->with(['user', 'book'])
            ->latest()
            ->limit(3)
            ->get();

        $recentComments = ChapterComment::query()
            ->whereHas('chapter', function ($c) {
                $c->where('is_discussion_visible', true);
            })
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

    public function show(Request $request, Book $book)
    {
        $book->load([
            'authors',
            'genres',
            'quotes',
            'chapters' => function ($builder) {
                $builder->where('is_published', true)->orderBy('number');
            },
            'reviews.user',
        ]);

        $visibleReviews = $book->reviews()
            ->with('user')
            ->visibleForSite($request->user())
            ->latest()
            ->get();

        $isFavorited = $request->user() ? $request->user()->hasFavorited($book) : false;
        $approvedReviewCount = $book->reviews()->where('status', Review::STATUS_APPROVED)->count();

        return view('books.show', [
            'book' => $book,
            'visibleReviews' => $visibleReviews,
            'isFavorited' => $isFavorited,
            'approvedReviewCount' => $approvedReviewCount,
            'footerPages' => PageController::pages(),
        ]);
    }
}
