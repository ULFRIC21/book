@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-3">
        <a href="{{ route('authors.index') }}" class="back-link">&larr; Все авторы</a>
    </div>

    <section class="surface-panel mb-4">
        <div class="eyebrow">Автор</div>
        <h1 class="section-title">{{ $author->name }}</h1>
        <p class="section-copy mb-0">{{ $author->bio ?: 'Биография пока не добавлена.' }}</p>
    </section>

    <section class="surface-panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="section-title mb-0">Книги автора</h2>
            <span class="section-chip">{{ $author->books->count() }}</span>
        </div>

        <div class="row g-4">
            @forelse($author->books as $book)
                <div class="col-12 col-md-6">
                    <article class="book-card h-100">
                        <div class="book-meta">{{ optional($book->published_at)->format('Y') ?: 'Без даты' }}</div>
                        <h3 class="book-title"><a href="{{ route('books.show', $book) }}" class="text-decoration-none">{{ $book->title }}</a></h3>
                        <div class="tag-row">
                            @foreach($book->genres as $genre)
                                <a href="{{ route('genres.show', $genre) }}" class="genre-tag">{{ $genre->name }}</a>
                            @endforeach
                        </div>
                        <p class="book-description">{{ \Illuminate\Support\Str::limit($book->description, 180) }}</p>
                    </article>
                </div>
            @empty
                <p class="section-copy mb-0">Пока ни одной книги не добавлено.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
