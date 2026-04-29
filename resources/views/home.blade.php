@extends('layouts.app')

@section('content')
<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <div class="eyebrow">Личный кабинет</div>
        <h1 class="section-title">Ваш книжный профиль</h1>
        <details class="panel">
            <summary style="cursor:pointer; list-style:none; display:flex; align-items:center; justify-content:space-between; gap:.8rem;">
                <span class="card-title mb-0">Статистика профиля</span>
                <span class="tag">Показать</span>
            </summary>
            <div class="grid-4 mt-3">
                <div class="panel"><div class="tag">Книг</div><div class="hero-stat-value">{{ $stats['books'] }}</div></div>
                <div class="panel"><div class="tag">Авторов</div><div class="hero-stat-value">{{ $stats['authors'] }}</div></div>
                <div class="panel"><div class="tag">Рецензий</div><div class="hero-stat-value">{{ $stats['reviews'] }}</div></div>
                <div class="panel"><div class="tag">Ваших рецензий</div><div class="hero-stat-value">{{ $myReviewCount }}</div></div>
            </div>
        </details>
    </div>
</section>

<section class="section-black bg-grid-black">
    <div class="section-inner">
        <h2 class="section-title">Быстрые действия</h2>
        <div class="grid-3">
            <a href="{{ route('books.index') }}" class="panel"><h3 class="card-title" style="color:#fff;">Каталог</h3><p class="section-copy">Перейти к подбору книг.</p></a>
            <a href="{{ route('wishlist.show') }}" class="panel"><h3 class="card-title" style="color:#fff;">Вишлист</h3><p class="section-copy">Посмотреть отложенные книги.</p></a>
            <a href="{{ route('checkout.create') }}" class="panel"><h3 class="card-title" style="color:#fff;">Клуб</h3><p class="section-copy">Управлять подпиской.</p></a>
        </div>
    </div>
</section>

<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <h2 class="section-title">Карточки книг на главной</h2>
        <div class="grid-4">
            @forelse($latestBooks as $book)
                <a href="{{ route('books.show', $book) }}" class="panel">
                    <div class="book-cover" style="background: linear-gradient(145deg, #1a1529 0%, #2b2147 70%, #6538e0 100%);">{{ $book->title }}</div>
                    <div style="padding-top:.8rem;">
                        <div class="tag">{{ $book->genres->first()->name ?? 'Книга' }}</div>
                        <h3 class="card-title">{{ $book->title }}</h3>
                        <div class="text-muted" style="font-size:.9rem; margin-top:.2rem;">{{ $book->authors->pluck('name')->join(', ') ?: 'Автор не указан' }}</div>
                        <div class="d-flex justify-content-between text-muted" style="font-size:.85rem; margin-top:.6rem;">
                            <span>{{ $book->pages ?: '—' }} стр.</span>
                            <span>{{ $book->reviews_count }} рец.</span>
                        </div>
                        <div style="margin-top:.7rem;">
                            <span class="club-button">Смотреть книгу</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="panel">
                    <h3 class="card-title">Книг пока нет</h3>
                    <p class="section-copy mb-0">После наполнения базы карточки появятся на главной.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
