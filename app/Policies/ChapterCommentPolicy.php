<?php

namespace App\Policies;

use App\Models\Chapter;
use App\Models\ChapterComment;
use App\Models\User;

class ChapterCommentPolicy
{
    public function create(User $user, Chapter $chapter): bool
    {
        return $chapter->is_published && $chapter->is_discussion_visible;
    }

    public function delete(User $user, ChapterComment $comment): bool
    {
        return (int) $comment->user_id === (int) $user->id;
    }
}

