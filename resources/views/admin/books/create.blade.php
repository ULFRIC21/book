@extends('layouts.app')

@section('content')
<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <a href="{{ route('admin.index') }}" class="club-link" style="color:#5a3df0;">← Админка</a>
        <h1 class="section-title mt-3">Новая книга</h1>
        <form method="POST" action="{{ route('admin.books.store') }}" class="panel mt-3">
            @csrf
            <div class="grid-2">
                <label class="section-copy">Название<input class="form-control mt-1" name="title" value="{{ old('title') }}" required></label>
                <label class="section-copy">ISBN<input class="form-control mt-1" name="isbn" value="{{ old('isbn') }}"></label>
            </div>
            <label class="section-copy d-block mt-3">Описание<textarea class="form-control mt-1" name="description" rows="5">{{ old('description') }}</textarea></label>
            <div class="grid-2 mt-3">
                <label class="section-copy">Страниц<input type="number" class="form-control mt-1" name="pages" value="{{ old('pages') }}"></label>
                <label class="section-copy">Цена (руб.)<input type="number" step="0.01" class="form-control mt-1" name="price_rub" value="{{ old('price_rub') }}"></label>
            </div>
            <div class="grid-2 mt-3">
                <label class="section-copy">Валюта<input class="form-control mt-1" name="currency" value="{{ old('currency', 'RUB') }}" maxlength="3"></label>
                <label class="section-copy">Дата выхода<input type="date" class="form-control mt-1" name="published_at" value="{{ old('published_at') }}"></label>
            </div>
            <label class="section-copy d-block mt-3">Путь к обложке (от public/)<input class="form-control mt-1" name="cover_path" value="{{ old('cover_path') }}" placeholder="images/covers/book.png"></label>
            <label class="section-copy d-block mt-3">Авторы (Ctrl для нескольких)
                <select name="author_ids[]" class="form-select mt-1" multiple size="6">
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}" {{ collect(old('author_ids'))->contains($author->id) ? 'selected' : '' }}>{{ $author->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="section-copy d-block mt-3">Жанры
                <select name="genre_ids[]" class="form-select mt-1" multiple size="6">
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}" {{ collect(old('genre_ids'))->contains($genre->id) ? 'selected' : '' }}>{{ $genre->name }}</option>
                    @endforeach
                </select>
            </label>
            <p class="section-copy mt-3 mb-1">Цитаты (необязательно)</p>
            @for($i = 0; $i < 3; $i++)
                <textarea name="quotes[{{ $i }}][text]" class="form-control mb-2" rows="2" placeholder="Цитата {{ $i + 1 }}">{{ old('quotes.'.$i.'.text') }}</textarea>
            @endfor
            <button class="club-button mt-3" type="submit">Создать</button>
        </form>
    </div>
</section>
@endsection
