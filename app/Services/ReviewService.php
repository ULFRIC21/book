<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;

class ReviewService
{
    public function upsertForBook(User $user, Book $book, array $data): Review
    {
        $data['rating'] = null;

        if (!$user->is_admin) {
            $data['status'] = Review::STATUS_PENDING;
        } else {
            $data['status'] = $data['status'] ?? Review::STATUS_APPROVED;
        }

        return Review::updateOrCreate(
            [
                'book_id' => $book->id,
                'user_id' => $user->id,
            ],
            $data
        );
    }

    public function delete(Review $review): void
    {
        $review->delete();
    }
}

