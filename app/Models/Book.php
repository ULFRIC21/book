<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_path',
        'language',
        'isbn',
        'pages',
        'price_cents',
        'currency',
        'published_at',
        'created_by_user_id',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function quotes()
    {
        return $this->hasMany(BookQuote::class)->orderBy('sort_order')->orderBy('id');
    }

    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class);
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class)->orderBy('number');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}

