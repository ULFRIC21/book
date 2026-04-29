<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function approve(Request $request, Review $review)
    {
        $review->update(['status' => Review::STATUS_APPROVED]);

        AdminLog::record($request->user(), 'review.approve', Review::class, $review->id, [
            'book_id' => $review->book_id,
        ]);

        return back()->with('status', 'Рецензия одобрена.');
    }

    public function hide(Request $request, Review $review)
    {
        $review->update(['status' => Review::STATUS_HIDDEN]);

        AdminLog::record($request->user(), 'review.hide', Review::class, $review->id, [
            'book_id' => $review->book_id,
        ]);

        return back()->with('status', 'Рецензия скрыта.');
    }

    public function destroy(Request $request, Review $review)
    {
        $id = $review->id;
        $bookId = $review->book_id;
        $review->delete();

        AdminLog::record($request->user(), 'review.delete', Review::class, $id, [
            'book_id' => $bookId,
        ]);

        return back()->with('status', 'Рецензия удалена.');
    }
}
