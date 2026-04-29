<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'number',
        'title',
        'body',
        'is_published',
        'is_discussion_visible',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'bool',
        'is_discussion_visible' => 'bool',
        'published_at' => 'datetime',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function comments()
    {
        return $this->hasMany(ChapterComment::class)->latest();
    }
}

