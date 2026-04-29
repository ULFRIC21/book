@extends('layouts.app')

@section('content')
<section class="section-black bg-grid-black">
    <div class="section-inner">
        <div class="eyebrow">Админ панель</div>
        <h1 class="section-title">Управление контентом</h1>
        <p class="section-copy">Доступ по адресу <strong>/admin</strong> только для пользователя с флагом администратора (<code>users.is_admin = 1</code>).</p>

        @if(session('status'))
            <div class="panel mb-3">{{ session('status') }}</div>
        @endif

        <div class="d-flex mb-4" style="gap:.6rem; flex-wrap:wrap;">
            <a href="{{ route('admin.books.create') }}" class="club-button">Новая книга</a>
            <a href="{{ route('admin.authors.create') }}" class="club-button club-button-secondary">Новый автор</a>
        </div>

        <h2 class="section-title" style="font-size:1.6rem;">Авторы</h2>
        <div class="panel mb-4">
            @forelse($authors as $author)
                <div class="d-flex justify-content-between align-items-center" style="padding:.5rem 0; border-bottom:1px solid #231d3a; gap:.6rem; flex-wrap:wrap;">
                    <span>{{ $author->name }}</span>
                    <a href="{{ route('admin.authors.edit', $author) }}" class="club-button club-button-secondary">Изменить</a>
                </div>
            @empty
                <p class="section-copy mb-0">Авторов нет.</p>
            @endforelse
            <div class="mt-3">{{ $authors->links() }}</div>
        </div>

        <h2 class="section-title" style="font-size:1.6rem;">Книги</h2>
        <div class="panel mb-4">
            @forelse($books as $book)
                <article style="padding:.7rem 0; border-bottom:1px solid #231d3a;">
                    <div class="d-flex justify-content-between align-items-center" style="gap:.8rem; flex-wrap:wrap;">
                        <div>
                            <strong>{{ $book->title }}</strong>
                            <div class="text-muted">{{ $book->authors->pluck('name')->join(', ') ?: 'Автор не указан' }} · {{ $book->reviews_count }} рец.</div>
                        </div>
                        <div class="d-flex" style="gap:.5rem; flex-wrap:wrap;">
                            <a href="{{ route('admin.books.edit', $book) }}" class="club-button club-button-secondary">Изменить</a>
                            <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Удалить книгу?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="club-button club-button-secondary">Удалить</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <p class="section-copy mb-0">Книг пока нет.</p>
            @endforelse
            <div class="mt-3">{{ $books->links() }}</div>
        </div>

        <h2 class="section-title" style="font-size:1.6rem;">Рецензии и модерация</h2>
        <div class="panel mb-4">
            @forelse($reviews as $review)
                <article style="padding:.7rem 0; border-bottom:1px solid #231d3a;">
                    <div class="d-flex justify-content-between align-items-start" style="gap:.8rem; flex-wrap:wrap;">
                        <div>
                            <strong>{{ $review->title ?: 'Рецензия' }}</strong>
                            <div class="text-muted">{{ $review->book ? $review->book->title : 'Книга' }} · {{ $review->user ? $review->user->name : 'Пользователь' }}</div>
                            <div class="text-muted" style="font-size:.8rem;">Статус: {{ $review->status }}</div>
                            <p class="section-copy mb-0 mt-2">{{ \Illuminate\Support\Str::limit($review->body, 200) }}</p>
                        </div>
                        <div class="d-flex" style="gap:.4rem; flex-wrap:wrap;">
                            <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                                @csrf
                                <button type="submit" class="club-button">Одобрить</button>
                            </form>
                            <form method="POST" action="{{ route('admin.reviews.hide', $review) }}">
                                @csrf
                                <button type="submit" class="club-button club-button-secondary">Скрыть</button>
                            </form>
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Удалить рецензию?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="club-button club-button-secondary">Удалить</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <p class="section-copy mb-0">Рецензий пока нет.</p>
            @endforelse
            <div class="mt-3">{{ $reviews->links() }}</div>
        </div>

        <h2 class="section-title" style="font-size:1.6rem;">Журнал действий администратора</h2>
        <div class="panel">
            @forelse($logs as $log)
                <div style="padding:.5rem 0; border-bottom:1px solid #231d3a; font-size:.88rem;">
                    <span class="text-muted">{{ $log->created_at->format('d.m.Y H:i') }}</span>
                    · <strong>{{ $log->user ? $log->user->name : '?' }}</strong>
                    · {{ $log->action }}
                    @if($log->subject_type)
                        · {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                    @endif
                </div>
            @empty
                <p class="section-copy mb-0">Записей пока нет.</p>
            @endforelse
            <div class="mt-3">{{ $logs->links() }}</div>
        </div>
    </div>
</section>
@endsection
