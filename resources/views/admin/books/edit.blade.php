@extends('layouts.app')

@section('content')
<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <a href="{{ route('admin.index') }}" class="club-link" style="color:#5a3df0;">← Админка</a>
        <h1 class="section-title mt-3">Редактировать: {{ $book->title }}</h1>
        <form method="POST" action="{{ route('admin.books.update', $book) }}" class="panel mt-3">
            @csrf
            @method('PUT')
            <div class="grid-2">
                <label class="section-copy">Название<input class="form-control mt-1" name="title" value="{{ old('title', $book->title) }}" required></label>
                <label class="section-copy">ISBN<input class="form-control mt-1" name="isbn" value="{{ old('isbn', $book->isbn) }}"></label>
            </div>
            <label class="section-copy d-block mt-3">Описание<textarea class="form-control mt-1" name="description" rows="5">{{ old('description', $book->description) }}</textarea></label>
            <div class="grid-2 mt-3">
                <label class="section-copy">Страниц<input type="number" class="form-control mt-1" name="pages" value="{{ old('pages', $book->pages) }}"></label>
                <label class="section-copy">Цена (руб.)<input type="number" step="0.01" class="form-control mt-1" name="price_rub" value="{{ old('price_rub', $book->price_cents !== null ? $book->price_cents / 100 : '') }}"></label>
            </div>
            <div class="grid-2 mt-3">
                <label class="section-copy">Валюта<input class="form-control mt-1" name="currency" value="{{ old('currency', $book->currency) }}" maxlength="3"></label>
                <label class="section-copy">Дата выхода<input type="date" class="form-control mt-1" name="published_at" value="{{ old('published_at', optional($book->published_at)->format('Y-m-d')) }}"></label>
            </div>
            <label class="section-copy d-block mt-3">Путь к обложке<input class="form-control mt-1" name="cover_path" value="{{ old('cover_path', $book->cover_path) }}"></label>
            <label class="section-copy d-block mt-3">Авторы
                <select name="author_ids[]" class="form-select mt-1" multiple size="6">
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}" {{ collect(old('author_ids', $book->authors->pluck('id')))->contains($author->id) ? 'selected' : '' }}>{{ $author->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="section-copy d-block mt-3">Жанры
                <select name="genre_ids[]" class="form-select mt-1" multiple size="6">
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}" {{ collect(old('genre_ids', $book->genres->pluck('id')))->contains($genre->id) ? 'selected' : '' }}>{{ $genre->name }}</option>
                    @endforeach
                </select>
            </label>
            <p class="section-copy mt-3 mb-1">Цитаты</p>
            @for($i = 0; $i < 3; $i++)
                @php
                    $qtext = old('quotes.'.$i.'.text');
                    if ($qtext === null && isset($book->quotes[$i])) {
                        $qtext = $book->quotes[$i]->quote_text;
                    }
                @endphp
                <textarea name="quotes[{{ $i }}][text]" class="form-control mb-2" rows="2">{{ $qtext }}</textarea>
            @endfor
            <button class="club-button mt-3" type="submit">Сохранить</button>
        </form>
    </div>
</section>
@endsection
