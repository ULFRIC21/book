<?php

namespace App\Http\Controllers;

use App\Models\Author;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::query()
            ->orderBy('name')
            ->paginate(30);

        return view('authors.index', [
            'authors' => $authors,
        ]);
    }

    public function show(Author $author)
    {
        $author->load(['books.authors', 'books.genres']);

        return view('authors.show', [
            'author' => $author,
        ]);
    }
}

