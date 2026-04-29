@extends('layouts.app')

@section('content')
@php
    $heroBooks = $featuredBooks->take(3)->values();
    if ($heroBooks->count() < 3) {
        $heroBooks = collect([
            (object) ['title' => '1984'],
            (object) ['title' => 'Мастер и Маргарита'],
            (object) ['title' => 'Дюна'],
        ]);
    }
    $booksStat = max($books->total(), 560);
    $reviewsStat = max($recentReviews->count(), 24);
    $commentsStat = max($recentComments->count(), 38);
@endphp
<section class="section-purple bg-grid-purple">
    <div class="section-inner hero-grid">
        <div>
            <div class="eyebrow">Книжный клуб · с 2026</div>
            <h1 class="hero-title display-title">Книжный клуб<br>медленно и вместе</h1>
            <p class="section-copy">Книжный клуб (каталог книг, вишлисты, рецензии, обсуждения глав). Всё, что нужно, чтобы перестать читать в одиночку.</p>
            <div class="d-flex" style="gap:.6rem; flex-wrap:wrap; margin-top:1rem;">
                <a href="#catalog" class="club-button">Открыть каталог</a>
                @guest
                    <a href="{{ route('register') }}" class="club-button club-button-secondary" style="color:#5a3df0; border-color:#5a3df0;">Войти в клуб</a>
                @else
                    <a href="{{ route('wishlist.show') }}" class="club-button club-button-secondary" style="color:#5a3df0; border-color:#5a3df0;">Мой вишлист</a>
                @endguest
            </div>
            <div class="hero-stats">
                <div><div class="hero-stat-value">{{ $booksStat }}</div><div class="text-muted">книг</div></div>
                <div><div class="hero-stat-value">{{ $reviewsStat }}</div><div class="text-muted">рецензий</div></div>
                <div><div class="hero-stat-value">{{ $commentsStat }}</div><div class="text-muted">обсуждений</div></div>
            </div>
        </div>
        <div class="stack-covers">
            <a href="{{ route('books.show', 'dune') }}" class="cover-card cover-a cover-real">
                <img src="{{ asset('images/covers/dune.png') }}" alt="Дюна">
            </a>
            <a href="{{ route('books.show', 'master-i-margarita') }}" class="cover-card cover-b cover-real">
                <img src="{{ asset('images/covers/master-i-margarita.png') }}" alt="Мастер и Маргарита">
            </a>
            <a href="{{ route('books.show', '1984') }}" class="cover-card cover-c cover-real">
                <img src="{{ asset('images/covers/1984.png') }}" alt="1984">
            </a>
        </div>
    </div>
</section>

<section class="section-purple bg-grid-purple" id="catalog">
    <div class="section-inner">
        <div class="d-flex justify-content-between align-items-end mb-3" style="flex-wrap:wrap; gap:.8rem;">
            <div>
                <div class="eyebrow">Каталог</div>
                <h2 class="section-title" style="margin-bottom:0;">Книги, которые мы читаем</h2>
            </div>
            <form class="search-form" method="GET" action="{{ route('books.index') }}" style="max-width:22rem;">
                <input class="form-control" type="search" name="q" value="{{ $q }}" placeholder="Поиск по названию или автору">
                <button class="club-button" type="submit">Найти</button>
            </form>
        </div>

        @if($books->isEmpty())
            <div class="panel mb-3">
                <h3 class="card-title">Каталог пока пуст</h3>
                <p class="section-copy mb-0">Запусти сидер демо-данных: <code>php artisan db:seed --class=DemoBookClubSeeder</code></p>
            </div>
        @endif

        <div class="catalog-grid">
            @foreach($books as $book)
                <a href="{{ route('books.show', $book) }}" class="panel catalog-book-card">
                    @if($book->cover_path)
                        <div class="book-cover catalog-book-cover catalog-book-cover-real">
                            <img src="{{ asset($book->cover_path) }}" alt="{{ $book->title }}">
                        </div>
                    @else
                        <div class="book-cover catalog-book-cover" style="background: linear-gradient(145deg, #1a1529 0%, #2b2147 70%, #6538e0 100%);">{{ $book->title }}</div>
                    @endif
                    <div class="catalog-book-card-body">
                        <div class="tag">{{ $book->genres->first()->name ?? 'Книга' }}</div>
                        <h3 class="card-title">{{ $book->title }}</h3>
                        <div class="text-muted" style="font-size:.9rem; margin-top:.2rem;">{{ $book->authors->pluck('name')->join(', ') ?: 'Автор не указан' }}</div>
                        <div class="d-flex justify-content-between text-muted" style="font-size:.85rem; margin-top:.6rem;">
                            <span>{{ $book->pages ?: '—' }} стр.</span>
                            <span>{{ $book->approved_reviews_count }} рец.</span>
                        </div>
                        <div class="catalog-book-card-btn">
                            <span class="club-button">Смотреть книгу</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="catalog-strips" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
        </div>

        @if($books->hasMorePages())
            <div class="catalog-more">
                <a href="{{ $books->nextPageUrl() }}" class="club-button">Смотреть больше</a>
            </div>
        @endif

        <div class="mt-4">
            {{ $books->links() }}
        </div>
    </div>
</section>

<section class="section-black bg-grid-black">
    <div class="section-inner">
        <h2 class="section-title">Рецензии</h2>
        <div class="grid-2">
            @forelse($recentReviews as $review)
                <a href="{{ $review->book ? route('books.show', $review->book) : route('books.index') }}" class="panel">
                    <div class="tag" style="color:#b9a6ff;">{{ $review->created_at->format('d.m.Y') }}</div>
                    <h3 class="card-title" style="color:#fff;">{{ $review->title ?: 'Рецензия' }}</h3>
                    <p class="section-copy">{{ \Illuminate\Support\Str::limit($review->body, 180) }}</p>
                    <div class="text-muted">{{ $review->user ? $review->user->name : 'Участник клуба' }}</div>
                </a>
            @empty
                <p class="section-copy">Пока нет рецензий.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="section-black bg-grid-black">
    <div class="section-inner">
        <h2 class="section-title">Обсуждение глав</h2>
        <div class="panel">
            @forelse($recentComments as $comment)
                <article style="padding:.75rem 0; border-bottom:1px solid #231d3a;">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $comment->user ? $comment->user->name : 'Участник клуба' }}</strong>
                        <span class="text-muted">{{ $comment->created_at->format('d.m.Y') }}</span>
                    </div>
                    <div class="text-muted" style="font-size:.85rem;">{{ optional(optional($comment->chapter)->book)->title }} @if($comment->chapter), {{ $comment->chapter->title }} @endif</div>
                    <p class="section-copy mb-0">{{ \Illuminate\Support\Str::limit($comment->body, 220) }}</p>
                </article>
            @empty
                <p class="section-copy mb-0">Пока нет обсуждений.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
