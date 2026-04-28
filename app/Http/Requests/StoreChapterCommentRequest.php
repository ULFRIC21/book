<?php

namespace App\Http\Requests;

use App\Models\Chapter;
use App\Models\ChapterComment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreChapterCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'integer', 'exists:chapter_comments,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $parentId = $this->input('parent_id');
            if (empty($parentId)) {
                return;
            }

            /** @var Chapter|null $chapter */
            $chapter = $this->route('chapter');
            if (!$chapter) {
                return;
            }

            $parent = ChapterComment::query()->find((int) $parentId);
            if (!$parent || (int) $parent->chapter_id !== (int) $chapter->id) {
                $validator->errors()->add('parent_id', 'Родительский комментарий не относится к этой главе.');
            }
        });
    }
}

