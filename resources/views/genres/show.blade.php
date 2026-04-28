@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-3">
        <a href="{{ route('genres.index') }}" class="back-link">&larr; Все жанры</a>
    </div>

    <section class="surface-panel mb-4">
        <div class="eyebrow">Жанр</div>
        <h1 class="section-title">{{ $genre->name }}</h1>
        <p class="section-copy mb-0">Подборка книг, которые можно обсуждать в одном тематическом цикле клуба.</p>
    </section>

    <div class="row g-4">
        @forelse($genre->books as $book)
            <div class="col-12 col-md-6 col-xl-4">
                <article class="book-card h-100">
                    <div class="book-meta">{{ $book->authors->pluck('name')->join(', ') }}</div>
                    <h2 class="book-title"><a href="{{ route('books.show', $book) }}" class="text-decoration-none">{{ $book->title }}</a></h2>
                    <p class="book-description">{{ \Illuminate\Support\Str::limit($book->description, 170) }}</p>
                </article>
            </div>
        @empty
            <div class="col-12">
                <p class="section-copy mb-0">В этом жанре пока нет книг.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
