@extends('layouts.app')

@section('content')
@php($sampleChapter = $book->chapters->first())
<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('books.index') }}" class="club-link" style="color:#5a3df0;">← Каталог</a>
        </div>
        <div class="grid-2">
            <div class="panel">
                @if($book->cover_path)
                    <div class="book-cover catalog-book-cover catalog-book-cover-real" style="height:auto; min-height:300px;">
                        <img src="{{ asset($book->cover_path) }}" alt="{{ $book->title }}">
                    </div>
                @else
                    <div class="book-cover" style="height:420px; background: linear-gradient(145deg, #1a1529 0%, #2b2147 70%, #6538e0 100%);">{{ $book->title }}</div>
                @endif
            </div>
            <div class="panel">
                <div class="tag">{{ $book->genres->first()->name ?? 'Книга' }}</div>
                <h1 class="hero-title display-title" style="font-size:3.1rem; color:#14121f;">{{ $book->title }}</h1>
                <div class="text-muted" style="margin-top:.4rem;">{{ $book->authors->pluck('name')->join(', ') }}</div>
                <div class="d-flex" style="gap:1rem; flex-wrap:wrap; margin:.9rem 0; color:#3a3450;">
                    <span>{{ $book->pages ?: '—' }} страниц</span>
                    <span>{{ $book->chapters->count() }} глав</span>
                    <span>{{ $approvedReviewCount }} рецензий (опубликовано)</span>
                    @if($book->price_cents !== null)
                        <span>{{ number_format($book->price_cents / 100, 0, ',', ' ') }} {{ $book->currency }} </span>
                    @endif
                </div>
                <p class="section-copy">{{ $book->description }}</p>
                <div class="d-flex" style="gap:.6rem; flex-wrap:wrap; margin-top:1rem;">
                    @if($sampleChapter)
                        <a href="{{ route('chapters.show', [$book, $sampleChapter]) }}" class="club-button">Первые страницы</a>
                    @endif
                    @auth
                        <form method="POST" action="{{ route('wishlist-items.store') }}">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <button class="club-button club-button-secondary" type="submit" style="color:#5a3df0; border-color:#5a3df0;">В вишлист</button>
                        </form>
                        @if($isFavorited)
                            <form method="POST" action="{{ route('favorites.destroy', $book) }}">
                                @csrf
                                @method('DELETE')
                                <button class="club-button club-button-secondary" type="submit" style="color:#5a3df0; border-color:#5a3df0;">Убрать из избранного</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('favorites.store', $book) }}">
                                @csrf
                                <button class="club-button club-button-secondary" type="submit" style="color:#5a3df0; border-color:#5a3df0;">В избранное</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        </div>

        @if($book->quotes->isNotEmpty())
            <div class="panel mt-3">
                <div class="tag">Цитаты из книги</div>
                @foreach($book->quotes as $quote)
                    <blockquote class="section-copy mb-2" style="margin-left:0; padding-left:1rem; border-left:3px solid #7c5cff;">
                        {{ $quote->quote_text }}
                    </blockquote>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="section-black bg-grid-black">
    <div class="section-inner">
        <h2 class="section-title">Рецензии читателей</h2>
        @auth
            <p class="section-copy mb-3">После отправки рецензия появляется у вас как «на модерации», пока администратор её не одобрит.</p>
            <form method="POST" action="{{ route('reviews.store', $book) }}" class="panel mb-4">
                @csrf
                <input type="text" name="title" class="form-control dark-field" value="{{ old('title') }}" maxlength="255" placeholder="Заголовок">
                <textarea name="body" class="form-control dark-field mt-3" rows="4" maxlength="5000" required placeholder="Текст рецензии">{{ old('body') }}</textarea>
                <button class="club-button mt-3" type="submit">Отправить на модерацию</button>
            </form>
        @endauth

        <div class="grid-2">
            @forelse($visibleReviews as $review)
                <article class="panel">
                    @if($review->status === \App\Models\Review::STATUS_PENDING && auth()->check() && (int) $review->user_id === (int) auth()->id())
                        <div class="tag" style="color:#ffb84d;">На модерации</div>
                    @endif
                    <div class="tag" style="color:#b9a6ff;">{{ $review->created_at->format('d.m.Y') }}</div>
                    <h3 class="card-title" style="color:#fff;">{{ $review->title ?: 'Рецензия' }}</h3>
                    <p class="section-copy">{{ $review->body }}</p>
                    <div class="text-muted">{{ $review->user ? $review->user->name : 'Участник клуба' }}</div>
                    @auth
                        @can('delete', $review)
                            <form method="POST" action="{{ route('reviews.destroy', [$book, $review]) }}" class="mt-3">
                                @csrf
                                @method('DELETE')
                                <button class="club-link-button" type="submit" style="color:#b9a6ff;">Удалить</button>
                            </form>
                        @endcan
                    @endauth
                </article>
            @empty
                <p class="section-copy">Пока нет опубликованных рецензий.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
