<?php

namespace App\Http\Controllers;

use App\Models\Genre;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::query()
            ->orderBy('name')
            ->paginate(60);

        return view('genres.index', [
            'genres' => $genres,
        ]);
    }

    public function show(Genre $genre)
    {
        $genre->load(['books.authors', 'books.genres']);

        return view('genres.show', [
            'genre' => $genre,
        ]);
    }
}

