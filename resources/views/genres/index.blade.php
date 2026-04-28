@extends('layouts.app')

@section('content')
<div class="container">
    <section class="surface-panel mb-4">
        <div class="eyebrow">Навигация по чтению</div>
        <h1 class="section-title">Жанры</h1>
        <p class="section-copy mb-0">Раздел помогает быстро выбрать настроение клуба: от антиутопий и фантастики до прозы для долгих разговоров.</p>
    </section>

    <div class="tag-cloud">
        @foreach($genres as $genre)
            <a href="{{ route('genres.show', $genre) }}" class="cloud-tag">{{ $genre->name }}</a>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $genres->links() }}
    </div>
</div>
@endsection
