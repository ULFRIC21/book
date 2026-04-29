<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\ChapterComment;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $wishlist = Wishlist::query()
            ->with('items.book')
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        return view('home', [
            'stats' => [
                'books' => Book::count(),
                'authors' => Author::count(),
                'reviews' => Review::count(),
                'comments' => ChapterComment::count(),
            ],
            'wishlist' => $wishlist,
            'myReviewCount' => $user->reviews()->count(),
            'latestBooks' => Book::query()
                ->with(['authors', 'genres'])
                ->withCount('reviews')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(4)
                ->get(),
        ]);
    }
}
