@extends('layouts.app')

@section('content')
<div class="container">
    <section class="surface-panel mb-4">
        <div class="eyebrow">Личное пространство</div>
        <h1 class="section-title">{{ $wishlist->name }}</h1>
        <p class="section-copy mb-0">Сюда попадают книги, к которым хочется вернуться, вынести на общее чтение или сохранить для следующего сезона клуба.</p>
    </section>

    @if(!$wishlist->items->count())
        <div class="surface-panel text-center">
            <h2 class="section-title">Список пока пуст</h2>
            <p class="section-copy mb-0">Откройте книгу из каталога и добавьте ее в свой список чтения вместе с заметкой.</p>
        </div>
    @endif

    <div class="stack-list">
        @foreach($wishlist->items as $item)
            <article class="surface-panel compact-panel">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <div class="book-meta">{{ $item->book->authors->pluck('name')->join(', ') }}</div>
                        <h2 class="book-title mb-2"><a href="{{ route('books.show', $item->book) }}" class="text-decoration-none">{{ $item->book->title }}</a></h2>
                        @if($item->note)
                            <p class="section-copy mb-0">{{ $item->note }}</p>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('wishlist-items.destroy', $item->book) }}">
                        @csrf
                        @method('DELETE')
                        <button class="club-link-button">Убрать из списка</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
