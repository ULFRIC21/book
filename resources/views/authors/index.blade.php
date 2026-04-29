@extends('layouts.app')

@section('content')
<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <div class="eyebrow">Авторы клуба</div>
        <h1 class="section-title">Полка авторов</h1>
        <p class="section-copy">Пять редакционных столбцов: портреты, короткие профили и коллаборации авторов в общих книгах.</p>

        <div class="authors-editorial-sheet mt-3">
            <div class="authors-editorial-title">Contributors</div>

            <div class="authors-columns">
                <article class="author-column-item author-column-how">
                    <div class="authors-editorial-how-mark">HOW</div>
                    <div class="author-column-text">
                        <p>
                            Редакционная полоса авторов книжного клуба. Этот раздел показывает, кто формирует чтения,
                            кто ведет обсуждения глав и кто задает тон для новых клубных подборок.
                        </p>
                        <p>
                            У каждого автора есть свой профиль: чем он занимается, какие жанры предпочитает и какие книги
                            в каталоге считаются наиболее обсуждаемыми в сообществе.
                        </p>
                        <p class="mb-0">
                            Если книга написана в соавторстве, в этом же столбце появляется второй портрет и короткая
                            пометка о коллаборации, чтобы сразу было видно творческий союз.
                        </p>
                    </div>
                </article>

                @foreach($authors as $index => $author)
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

                        $collaborator = $author->books
                            ->flatMap(fn ($book) => $book->authors)
                            ->first(fn ($coAuthor) => (int) $coAuthor->id !== (int) $author->id);

                        $collaboratorImage = null;
                        if ($collaborator) {
                            $collaboratorName = mb_strtolower($collaborator->name);
                            if (str_contains($collaboratorName, 'орруэлл') || str_contains($collaboratorName, 'orwell')) {
                                $collaboratorImage = asset('images/authors/George_Orwell,_c._1940_(41928180381).jpg');
                            } elseif (str_contains($collaboratorName, 'толкин') || str_contains($collaboratorName, 'tolkien')) {
                                $collaboratorImage = asset('images/authors/j-rr-tolkein.webp');
                            } elseif (str_contains($collaboratorName, 'дюма')) {
                                $collaboratorImage = asset('images/authors/Александр Дюма.webp');
                            } elseif (str_contains($collaboratorName, 'мартин')) {
                                $collaboratorImage = asset('images/authors/Джордж Мартин.jpg.webp');
                            } elseif (str_contains($collaboratorName, 'гинзбург')) {
                                $collaboratorImage = asset('images/authors/Евгения_Гинзбург.jpg');
                            }
                        }

                        $imageOnBottom = $index % 2 === 1;
                        $roleTexts = [
                            'В клубе ведет авторские подборки и разборы ключевых тем по каждой книге.',
                            'Курирует читательские обсуждения и помогает собирать совместные рецензии.',
                            'Отвечает за литературные встречи и тематические беседы после чтения глав.',
                            'Формирует рекомендательные списки для новых участников книжного клуба.',
                            'Поддерживает рубрику коротких заметок о стиле, языке и композиции книг.',
                        ];
                        $focusTexts = [
                            'Фокус автора: характеры героев, устройство мира и сильные сюжетные повороты.',
                            'Основной интерес: язык текста, подтекст, исторический контекст и символы.',
                            'Акцент в обзорах: темп повествования, драматургия сцен и атмосфера книги.',
                            'Чаще всего обсуждает: моральные выборы, внутренние конфликты и идеи автора.',
                            'В аналитике делает упор на структуру глав и выразительность диалогов.',
                        ];
                        $roleText = $roleTexts[$index % count($roleTexts)];
                        $focusText = $focusTexts[$index % count($focusTexts)];
                    @endphp

                    <article class="author-column-item {{ $imageOnBottom ? 'photo-bottom' : 'photo-top' }} author-variant-{{ ($index % 5) + 1 }}">
                        @if(!$imageOnBottom)
                            <a class="author-photo-block" href="{{ route('authors.show', $author) }}">
                                <img
                                    src="{{ $authorImage ?: 'https://ui-avatars.com/api/?name=' . urlencode($author->name) . '&background=20173d&color=ffffff&size=240&bold=true' }}"
                                    alt="{{ $author->name }}"
                                    loading="lazy"
                                >
                            </a>
                        @endif

                        <div class="author-column-text">
                            <div class="author-name-line">
                                <a href="{{ route('authors.show', $author) }}">{{ $author->name }}</a>
                            </div>
                            <p class="mb-2">{{ \Illuminate\Support\Str::limit($author->bio ?: 'Автор клуба. Пишет художественные и документальные произведения, участвует в дискуссиях и тематических чтениях.', 165) }}</p>
                            <p class="mb-2">{{ $roleText }}</p>
                            <p class="mb-2">{{ $focusText }}</p>
                            <p class="mb-2">В профиле автора собраны его произведения, популярные рецензии читателей и заметки по ключевым темам обсуждения.</p>
                            <p class="mb-1 text-muted">{{ $author->books_count }} книг в каталоге</p>

                            @if($collaborator)
                                <p class="mb-2"><strong>Коллаборация:</strong> писал(а) книги вместе с {{ $collaborator->name }}.</p>
                                <a class="author-photo-block author-photo-collab" href="{{ route('authors.show', $collaborator) }}">
                                    <img
                                        src="{{ $collaboratorImage ?: 'https://ui-avatars.com/api/?name=' . urlencode($collaborator->name) . '&background=3a286d&color=ffffff&size=220&bold=true' }}"
                                        alt="{{ $collaborator->name }}"
                                        loading="lazy"
                                    >
                                </a>
                            @endif

                            <div class="author-card-action">
                                <a href="{{ route('authors.show', $author) }}" class="club-button">Поинтересоваться</a>
                            </div>
                        </div>

                        @if($imageOnBottom)
                            <a class="author-photo-block" href="{{ route('authors.show', $author) }}">
                                <img
                                    src="{{ $authorImage ?: 'https://ui-avatars.com/api/?name=' . urlencode($author->name) . '&background=20173d&color=ffffff&size=240&bold=true' }}"
                                    alt="{{ $author->name }}"
                                    loading="lazy"
                                >
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>

        <div class="mt-4">
            {{ $authors->links() }}
        </div>
    </div>
</section>
@endsection
