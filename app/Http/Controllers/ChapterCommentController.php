<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChapterCommentRequest;
use App\Models\Chapter;
use App\Models\ChapterComment;
use App\Models\User;

class ChapterCommentController extends Controller
{
    public function store(StoreChapterCommentRequest $request, Chapter $chapter)
    {
        if (!$chapter->is_published || !$chapter->is_discussion_visible) {
            return redirect()->back();
        }

        $data = $request->validated();
        $user = $request->user() ?: $this->resolveGuestUser();

        ChapterComment::create([
            'chapter_id' => $chapter->id,
            'user_id' => $user->id,
            'parent_id' => $data['parent_id'] ?? null,
            'body' => $data['body'],
        ]);

        return redirect()->back();
    }

    private function resolveGuestUser(): User
    {
        /** @var User $guest */
        $guest = User::query()->firstOrCreate(
            ['email' => 'guest-comment@bookclub.local'],
            [
                'name' => 'Гость',
                'password' => 'guest-comment',
            ]
        );

        return $guest;
    }
}

