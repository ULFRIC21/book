@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-3">
        <a href="{{ route('books.show', $book) }}" class="back-link">&larr; К странице книги</a>
    </div>

    <section class="surface-panel mb-4">
        <div class="eyebrow">{{ $book->title }}</div>
        <h1 class="section-title">{{ $chapter->title }}</h1>
        <p class="section-copy mb-0">Сейчас здесь только фрагмент. Позже можно будет решить, как показывать предпросмотр, полный текст и редакторские ограничения доступа.</p>
    </section>

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <article class="reading-panel">
                <div class="reading-body">{{ \Illuminate\Support\Str::limit($chapter->body ?: 'Текст главы пока не добавлен.', 1800) }}</div>
            </article>
        </div>

        <div class="col-12 col-xl-5">
            <section class="comments-stage h-100">
                <div class="comments-stage-head">
                    <div class="comments-stage-title">@if($discussionVisible) {{ $chapter->comments->count() }} комментариев @else Обсуждение закрыто @endif</div>
                    <div class="comments-stage-pill">к главе</div>
                </div>

                @if(!$discussionVisible)
                    <p class="section-copy mb-3">Обсуждение этой главы временно скрыто модератором. Текст главы доступен для чтения.</p>
                @endif

                @if($discussionVisible)
                    <form method="POST" action="{{ route('chapter-comments.store', $chapter) }}" class="comment-dark-form">
                        @csrf
                        <label class="form-label">Ваш комментарий</label>
                        <textarea name="body" class="form-control form-control-dark mb-2" rows="4" maxlength="2000" required placeholder="Что хочется обсудить в этом фрагменте?">{{ old('body') }}</textarea>
                        <button class="club-button" type="submit">Отправить</button>
                    </form>
                @endif

                @if($discussionVisible)
                <div class="comments-timeline">
                    @forelse($chapter->comments as $comment)
                        <article class="comment-thread-card">
                            <div class="comment-thread-avatar">{{ mb_substr($comment->user ? $comment->user->name : 'У', 0, 1) }}</div>
                            <div class="comment-thread-body">
                                <div class="comment-thread-head">
                                    <div>
                                        <span class="comment-author">{{ $comment->user ? $comment->user->name : 'Участник клуба' }}</span>
                                        <span class="comment-role">читатель клуба</span>
                                        <div class="comment-date">{{ $comment->created_at->format('d.m.Y H:i') }}</div>
                                    </div>
                                </div>
                                <p class="comment-body comment-body-dark mb-0">{{ $comment->body }}</p>
                            </div>
                        </article>
                    @empty
                        <p class="section-copy mb-0">Комментариев пока нет.</p>
                    @endforelse
                </div>
                @endif
            </section>
        </div>
    </div>
</div>
@endsection
