<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChapterCommentRequest;
use App\Models\Chapter;
use App\Models\ChapterComment;

class ChapterCommentController extends Controller
{
    public function store(StoreChapterCommentRequest $request, Chapter $chapter)
    {
        $this->authorize('create', [ChapterComment::class, $chapter]);
        $data = $request->validated();

        ChapterComment::create([
            'chapter_id' => $chapter->id,
            'user_id' => $request->user()->id,
            'parent_id' => $data['parent_id'] ?? null,
            'body' => $data['body'],
        ]);

        return redirect()->back();
    }
}

