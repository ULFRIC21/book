<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\WishlistItem;

class WishlistService
{
    public function getOrCreateDefault(User $user): Wishlist
    {
        return Wishlist::firstOrCreate(
            [
                'user_id' => $user->id,
                'name' => 'Wishlist',
            ],
            [
                'is_public' => false,
            ]
        );
    }

    public function addBook(User $user, int $bookId, ?string $note = null): WishlistItem
    {
        $wishlist = $this->getOrCreateDefault($user);

        return WishlistItem::firstOrCreate(
            [
                'wishlist_id' => $wishlist->id,
                'book_id' => $bookId,
            ],
            [
                'note' => $note,
            ]
        );
    }

    public function removeBook(User $user, Book $book): void
    {
        $wishlist = Wishlist::query()
            ->where('user_id', $user->id)
            ->where('name', 'Wishlist')
            ->first();

        if (!$wishlist) {
            return;
        }

        WishlistItem::query()
            ->where('wishlist_id', $wishlist->id)
            ->where('book_id', $book->id)
            ->delete();
    }
}

