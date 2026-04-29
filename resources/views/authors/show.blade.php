@extends('layouts.app')

@section('content')
@php
    $authorName = mb_strtolower($author->name);
    $authorImage = null;
    if (str_contains($authorName, 'орруэлл') || str_contains($authorName, 'orwell')) {
        $authorImage = asset('images/authors/George_Orwell,_c._1940_(41928180381).jpg');
    } elseif (str_contains($authorName, 'толкин') || str_contains($authorName, 'tolkien')) {
        $authorImage = asset('images/authors/j-rr-tolkein.webp');
    } elseif (str_contains($authorName, 'дюма')) {
        $authorImage = asset('images/authors/Александр Дюма.webp');
    } elseif (str_contains($authorName, 'мартин')) {
        $authorImage = asset('images/authors/Джордж Мартин.jpg.webp');
    } elseif (str_contains($authorName, 'гинзбург')) {
        $authorImage = asset('images/authors/Евгения_Гинзбург.jpg');
    }
@endphp
<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <a href="{{ route('authors.index') }}" class="club-link" style="color:#5a3df0;">← Все авторы</a>

        <div class="panel mt-3 author-profile-panel">
            <div class="author-profile-photo">
                <img
                    src="{{ $authorImage ?: 'https://ui-avatars.com/api/?name=' . urlencode($author->name) . '&background=20173d&color=ffffff&size=320&bold=true' }}"
                    alt="{{ $author->name }}"
                    loading="lazy"
                >
            </div>
            <div>
                <div class="tag">Автор</div>
                <h1 class="section-title mb-2">{{ $author->name }}</h1>
                <p class="section-copy mb-2">{{ $author->bio ?: 'Биография пока не добавлена.' }}</p>
                <p class="section-copy mb-2">На этой странице собраны популярные произведения автора, все книги в каталоге, а также активность читателей в рецензиях.</p>
                <div class="text-muted">{{ $author->books_count }} книг в каталоге</div>
            </div>
        </div>
    </div>
</section>

<section class="section-black bg-grid-black">
    <div class="section-inner">
        <h2 class="section-title">Популярные книги автора</h2>
        <div class="author-books-grid">
            @forelse($popularBooks as $book)
                @php
                    $bookTitle = mb_strtolower($book->title);
                    $bookCover = null;
                    if (str_contains($bookTitle, '1984')) {
                        $bookCover = asset('images/covers/1984.png');
                    } elseif (str_contains($bookTitle, 'дюна')) {
                        $bookCover = asset('images/covers/dune.png');
                    } elseif (str_contains($bookTitle, 'мастер и маргарита')) {
                        $bookCover = asset('images/covers/master-i-margarita.png');
                    } elseif (str_contains($bookTitle, 'монте-кристо')) {
                        $bookCover = asset('images/covers/Aleksandr_Dyuma__Graf_MonteKristo.jpeg');
                    } elseif (str_contains($bookTitle, 'буря мечей')) {
                        $bookCover = asset('images/covers/Dzhordzh_Martin__Burya_mechej.jpeg');
                    } elseif (str_contains($bookTitle, 'крутой маршрут')) {
                        $bookCover = asset('images/covers/Evgeniya_Ginzburg__Krutoj_marshrut.jpeg');
                    } elseif (str_contains($bookTitle, 'гарри поттер')) {
                        $bookCover = asset('images/covers/__Garri_Potter_i_uznik_Azkabana.jpeg');
                    }
                @endphp
                <a href="{{ route('books.show', $book) }}" class="panel catalog-book-card">
                    @if($bookCover)
                        <div class="book-cover catalog-book-cover catalog-book-cover-real">
                            <img src="{{ $bookCover }}" alt="{{ $book->title }}" loading="lazy">
                        </div>
                    @else
                        <div class="book-cover catalog-book-cover" style="background: linear-gradient(145deg, #1a1529 0%, #2b2147 70%, #6538e0 100%);">{{ $book->title }}</div>
                    @endif
                    <div style="padding-top:.8rem;">
                        <div class="tag" style="color:#b9a6ff;">{{ $book->genres->first()->name ?? 'Книга' }}</div>
                        <h3 class="card-title" style="color:#fff;">{{ $book->title }}</h3>
                        <div class="text-muted">{{ $book->reviews_count }} рец.</div>
                        <p class="text-muted mb-0" style="font-size:.84rem; margin-top:.35rem;">Книга часто попадает в подборки и обсуждения участников клуба.</p>
                        <div class="author-card-action"><span class="club-button">Поинтересоваться</span></div>
                    </div>
                </a>
            @empty
                <p class="section-copy mb-0">Популярные книги пока не определены.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <h2 class="section-title">Все книги автора</h2>
        <div class="author-books-grid">
            @forelse($books as $book)
                @php
                    $bookTitle = mb_strtolower($book->title);
                    $bookCover = null;
                    if (str_contains($bookTitle, '1984')) {
                        $bookCover = asset('images/covers/1984.png');
                    } elseif (str_contains($bookTitle, 'дюна')) {
                        $bookCover = asset('images/covers/dune.png');
                    } elseif (str_contains($bookTitle, 'мастер и маргарита')) {
                        $bookCover = asset('images/covers/master-i-margarita.png');
                    } elseif (str_contains($bookTitle, 'монте-кристо')) {
                        $bookCover = asset('images/covers/Aleksandr_Dyuma__Graf_MonteKristo.jpeg');
                    } elseif (str_contains($bookTitle, 'буря мечей')) {
                        $bookCover = asset('images/covers/Dzhordzh_Martin__Burya_mechej.jpeg');
                    } elseif (str_contains($bookTitle, 'крутой маршрут')) {
                        $bookCover = asset('images/covers/Evgeniya_Ginzburg__Krutoj_marshrut.jpeg');
                    } elseif (str_contains($bookTitle, 'гарри поттер')) {
                        $bookCover = asset('images/covers/__Garri_Potter_i_uznik_Azkabana.jpeg');
                    }
                @endphp
                <a href="{{ route('books.show', $book) }}" class="panel catalog-book-card">
                    @if($bookCover)
                        <div class="book-cover catalog-book-cover catalog-book-cover-real">
                            <img src="{{ $bookCover }}" alt="{{ $book->title }}" loading="lazy">
                        </div>
                    @else
                        <div class="book-cover catalog-book-cover" style="background: linear-gradient(145deg, #1a1529 0%, #2b2147 70%, #6538e0 100%);">{{ $book->title }}</div>
                    @endif
                    <div style="padding-top:.8rem;">
                        <div class="tag">{{ $book->genres->first()->name ?? 'Книга' }}</div>
                        <h3 class="card-title">{{ $book->title }}</h3>
                        <div class="text-muted">{{ optional($book->published_at)->format('Y') ?: 'Без даты' }} · {{ $book->reviews_count }} рец.</div>
                        <p class="text-muted mb-0" style="font-size:.84rem; margin-top:.35rem;">Описание и первые страницы доступны на карточке произведения.</p>
                        <div class="author-card-action"><span class="club-button">Поинтересоваться</span></div>
                    </div>
                </a>
            @empty
                <p class="section-copy mb-0">У автора пока нет книг в каталоге.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
