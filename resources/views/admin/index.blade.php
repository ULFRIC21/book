@extends('layouts.app')

@section('content')
<section class="section-black bg-grid-black">
    <div class="section-inner">
        <div class="eyebrow">Админ панель</div>
        <h1 class="section-title">Управление книгами и рецензиями</h1>
        @if(session('status'))
            <div class="panel mb-3">{{ session('status') }}</div>
        @endif

        <h2 class="section-title" style="font-size:2rem;">Книги в базе данных</h2>
        <div class="panel mb-4">
            @forelse($books as $book)
                <article style="padding:.7rem 0; border-bottom:1px solid #231d3a;">
                    <div class="d-flex justify-content-between align-items-center" style="gap:.8rem; flex-wrap:wrap;">
                        <div>
                            <strong>{{ $book->title }}</strong>
                            <div class="text-muted">{{ $book->authors->pluck('name')->join(', ') ?: 'Автор не указан' }} · {{ $book->reviews_count }} рец.</div>
                        </div>
                        <form method="POST" action="{{ route('admin.books.destroy', $book) }}">
                            @csrf
                            @method('DELETE')
                            <button class="club-button club-button-secondary">Удалить книгу</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="section-copy mb-0">Книг пока нет.</p>
            @endforelse
            <div class="mt-3">{{ $books->links() }}</div>
        </div>

        <h2 class="section-title" style="font-size:2rem;">Рецензии из базы данных</h2>
        <div class="panel">
            @forelse($reviews as $review)
                <article style="padding:.7rem 0; border-bottom:1px solid #231d3a;">
                    <div class="d-flex justify-content-between align-items-center" style="gap:.8rem; flex-wrap:wrap;">
                        <div>
                            <strong>{{ $review->title ?: 'Рецензия' }}</strong>
                            <div class="text-muted">{{ $review->book ? $review->book->title : 'Книга удалена' }} · {{ $review->user ? $review->user->name : 'Пользователь' }}</div>
                        </div>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}">
                            @csrf
                            @method('DELETE')
                            <button class="club-button club-button-secondary">Удалить рецензию</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="section-copy mb-0">Рецензий пока нет.</p>
            @endforelse
            <div class="mt-3">{{ $reviews->links() }}</div>
        </div>
    </div>
</section>
@endsection
