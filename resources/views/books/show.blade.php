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
                <div class="book-cover" style="height:420px; background: linear-gradient(145deg, #1a1529 0%, #2b2147 70%, #6538e0 100%);">{{ $book->title }}</div>
            </div>
            <div class="panel">
                <div class="tag">{{ $book->genres->first()->name ?? 'Книга' }}</div>
                <h1 class="hero-title display-title" style="font-size:3.1rem; color:#14121f;">{{ $book->title }}</h1>
                <div class="text-muted" style="margin-top:.4rem;">{{ $book->authors->pluck('name')->join(', ') }}</div>
                <div class="d-flex" style="gap:1rem; flex-wrap:wrap; margin:.9rem 0; color:#3a3450;">
                    <span>{{ $book->pages ?: '—' }} страниц</span>
                    <span>{{ $book->chapters->count() }} глав</span>
                    <span>{{ $book->reviews->count() }} рецензий</span>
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
                            <button class="club-button club-button-secondary" style="color:#5a3df0; border-color:#5a3df0;">В вишлист</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-black bg-grid-black">
    <div class="section-inner">
        <h2 class="section-title">Рецензии читателей</h2>
        @auth
            <form method="POST" action="{{ route('reviews.store', $book) }}" class="panel mb-4">
                @csrf
                <div class="grid-2">
                    <input type="number" name="rating" min="1" max="5" class="form-control dark-field" value="{{ old('rating') }}" placeholder="Оценка 1-5">
                    <input type="text" name="title" class="form-control dark-field" value="{{ old('title') }}" maxlength="255" placeholder="Заголовок">
                </div>
                <textarea name="body" class="form-control dark-field mt-3" rows="4" maxlength="5000" required placeholder="Текст рецензии">{{ old('body') }}</textarea>
                <button class="club-button mt-3">Опубликовать</button>
            </form>
        @endauth

        <div class="grid-2">
            @forelse($book->reviews as $review)
                <article class="panel">
                    <div class="tag" style="color:#b9a6ff;">{{ $review->created_at->format('d.m.Y') }}</div>
                    <h3 class="card-title" style="color:#fff;">{{ $review->title ?: 'Рецензия' }}</h3>
                    <p class="section-copy">{{ $review->body }}</p>
                    <div class="text-muted">{{ $review->user ? $review->user->name : 'Участник клуба' }}</div>
                    @auth
                        @if((int) $review->user_id === (int) auth()->id())
                            <form method="POST" action="{{ route('reviews.destroy', [$book, $review]) }}" class="mt-3">
                                @csrf
                                @method('DELETE')
                                <button class="club-link-button" style="color:#b9a6ff;">Удалить</button>
                            </form>
                        @endif
                    @endauth
                </article>
            @empty
                <p class="section-copy">Пока нет рецензий.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
