@extends('layouts.app')

@section('content')
<div class="container">
    <section class="page-shell">
        <div class="eyebrow">Раздел сайта</div>
        <h1 class="section-title">{{ $page['title'] }}</h1>
        <p class="section-copy">{{ $page['lead'] }}</p>

        <div class="page-body">
            <p>Эта страница уже заведена в структуре сайта и готова для дальнейшего наполнения. Здесь можно разместить редакционный текст, инструкции, контакты, условия сотрудничества или каталогические подборки.</p>
            <p>Сейчас она работает как полноценная самостоятельная страница, чтобы навигация сайта уже была собрана по-взрослому, без пустых ссылок и незавершённых переходов.</p>
        </div>
    </section>
</div>
@endsection
