@extends('layouts.app')

@section('content')
<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <div class="eyebrow">Избранное</div>
        <h1 class="section-title">Ваши книги</h1>
        @if(session('status'))
            <div class="panel mb-3">{{ session('status') }}</div>
        @endif
        <div class="catalog-grid">
            @forelse($books as $book)
                <a href="{{ route('books.show', $book) }}" class="panel catalog-book-card">
                    @if($book->cover_path)
                        <div class="book-cover catalog-book-cover catalog-book-cover-real">
                            <img src="{{ asset($book->cover_path) }}" alt="{{ $book->title }}">
                        </div>
                    @else
                        <div class="book-cover catalog-book-cover" style="background: linear-gradient(145deg, #1a1529 0%, #2b2147 70%, #6538e0 100%);">{{ $book->title }}</div>
                    @endif
                    <div style="padding-top:.8rem;">
                        <div class="tag">{{ $book->genres->first()->name ?? 'Книга' }}</div>
                        <h3 class="card-title">{{ $book->title }}</h3>
                        <div class="text-muted" style="font-size:.9rem;">{{ $book->authors->pluck('name')->join(', ') }}</div>
                        <div class="text-muted" style="font-size:.85rem; margin-top:.5rem;">{{ $book->approved_reviews_count ?? 0 }} рец.</div>
                        <form method="POST" action="{{ route('favorites.destroy', $book) }}" style="margin-top:.7rem;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="club-button club-button-secondary" style="width:100%; color:#5a3df0;">Убрать из избранного</button>
                        </form>
                    </div>
                </a>
            @empty
                <p class="section-copy">В избранном пока пусто.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $books->links() }}</div>
    </div>
</section>
@endsection
