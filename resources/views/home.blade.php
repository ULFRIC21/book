@extends('layouts.app')

@section('content')
<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <div class="eyebrow">Личный кабинет</div>
        <h1 class="section-title">Ваш книжный профиль</h1>
        <div class="grid-4">
            <div class="panel"><div class="tag">Книг</div><div class="hero-stat-value">{{ $stats['books'] }}</div></div>
            <div class="panel"><div class="tag">Авторов</div><div class="hero-stat-value">{{ $stats['authors'] }}</div></div>
            <div class="panel"><div class="tag">Рецензий</div><div class="hero-stat-value">{{ $stats['reviews'] }}</div></div>
            <div class="panel"><div class="tag">Ваших рецензий</div><div class="hero-stat-value">{{ $myReviewCount }}</div></div>
        </div>
    </div>
</section>

<section class="section-black bg-grid-black">
    <div class="section-inner">
        <h2 class="section-title">Быстрые действия</h2>
        <div class="grid-3">
            <a href="{{ route('books.index') }}" class="panel"><h3 class="card-title" style="color:#fff;">Каталог</h3><p class="section-copy">Перейти к подбору книг.</p></a>
            <a href="{{ route('wishlist.show') }}" class="panel"><h3 class="card-title" style="color:#fff;">Вишлист</h3><p class="section-copy">Посмотреть отложенные книги.</p></a>
            <a href="{{ route('checkout.create') }}" class="panel"><h3 class="card-title" style="color:#fff;">Клуб</h3><p class="section-copy">Управлять подпиской.</p></a>
        </div>
    </div>
</section>
@endsection
