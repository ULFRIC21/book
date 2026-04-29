<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $books = $request->user()
            ->favoriteBooks()
            ->with(['authors', 'genres'])
            ->withCount([
                'reviews as approved_reviews_count' => function ($q) {
                    $q->where('status', Review::STATUS_APPROVED);
                },
            ])
            ->orderByDesc('favorites.created_at')
            ->paginate(12);

        return view('favorites.index', compact('books'));
    }

    public function store(Request $request, Book $book)
    {
        $request->user()->favoriteBooks()->syncWithoutDetaching([$book->id]);

        return back()->with('status', 'Книга добавлена в избранное.');
    }

    public function destroy(Request $request, Book $book)
    {
        $request->user()->favoriteBooks()->detach($book->id);

        return back()->with('status', 'Книга убрана из избранного.');
    }
}
