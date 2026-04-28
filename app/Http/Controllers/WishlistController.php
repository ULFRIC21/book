<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function show(Request $request)
    {
        $wishlist = Wishlist::firstOrCreate(
            [
                'user_id' => $request->user()->id,
                'name' => 'Wishlist',
            ],
            [
                'is_public' => false,
            ]
        );

        $this->authorize('view', $wishlist);
        $wishlist->load(['items.book.authors', 'items.book.genres']);

        return view('wishlist.show', [
            'wishlist' => $wishlist,
        ]);
    }
}

