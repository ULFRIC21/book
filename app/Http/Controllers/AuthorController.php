<?php

namespace App\Http\Controllers;

use App\Models\Author;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::query()
            ->with([
                'books.authors:id,name,slug',
            ])
            ->withCount('books')
            ->orderBy('name')
            ->paginate(30);

        return view('authors.index', [
            'authors' => $authors,
        ]);
    }

    public function show(Author $author)
    {
        $author->loadCount('books');
        $books = $author->books()
            ->with(['authors', 'genres'])
            ->withCount('reviews')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $popularBooks = $author->books()
            ->with(['authors', 'genres'])
            ->withCount('reviews')
            ->orderByDesc('reviews_count')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('authors.show', [
            'author' => $author,
            'books' => $books,
            'popularBooks' => $popularBooks,
        ]);
    }
}

