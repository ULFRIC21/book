<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Chapter;

class ChapterController extends Controller
{
    public function show(Book $book, Chapter $chapter)
    {
        if ((int) $chapter->book_id !== (int) $book->id) {
            abort(404);
        }

        if (!$chapter->is_published) {
            abort(404);
        }

        $chapter->load(['book', 'comments.user']);

        return view('chapters.show', [
            'book' => $book,
            'chapter' => $chapter,
            'discussionVisible' => $chapter->is_discussion_visible,
        ]);
    }
}

