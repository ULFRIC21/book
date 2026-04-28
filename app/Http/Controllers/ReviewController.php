<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Book;
use App\Models\Review;
use App\Services\ReviewService;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Book $book, ReviewService $reviewService)
    {
        $reviewService->upsertForBook($request->user(), $book, $request->validated());

        return redirect()->route('books.show', $book);
    }

    public function destroy(Book $book, Review $review)
    {
        if ((int) $review->book_id !== (int) $book->id) {
            abort(404);
        }

        $this->authorize('delete', $review);
        $review->delete();

        return redirect()->route('books.show', $book);
    }
}

