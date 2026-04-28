<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWishlistItemRequest;
use App\Models\Book;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use App\Services\WishlistService;

class WishlistItemController extends Controller
{
    public function store(StoreWishlistItemRequest $request, WishlistService $wishlistService)
    {
        $data = $request->validated();
        $wishlistService->addBook($request->user(), (int) $data['book_id'], $data['note'] ?? null);

        return redirect()->back();
    }

    public function destroy(Request $request, Book $book, WishlistService $wishlistService)
    {
        $wishlist = Wishlist::query()
            ->where('user_id', $request->user()->id)
            ->where('name', 'Wishlist')
            ->first();

        if ($wishlist) {
            $this->authorize('update', $wishlist);
        }
        $wishlistService->removeBook($request->user(), $book);

        return redirect()->back();
    }
}

