@extends('layouts.app')

@section('content')
<div class="container">
    <section class="surface-panel mb-4">
        <div class="eyebrow">Авторы клуба</div>
        <h1 class="section-title">Полка авторов</h1>
        <p class="section-copy mb-0">Здесь собраны писатели, вокруг которых строятся наши тематические чтения и дискуссии.</p>
    </section>

    <div class="row g-4">
        @foreach($authors as $author)
            <div class="col-12 col-md-6 col-xl-4">
                <a class="entity-card h-100" href="{{ route('authors.show', $author) }}">
                    <span class="entity-kicker">Автор</span>
                    <span class="entity-title">{{ $author->name }}</span>
                    <span class="entity-copy">{{ \Illuminate\Support\Str::limit($author->bio, 140) }}</span>
                </a>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $authors->links() }}
    </div>
</div>
@endsection
