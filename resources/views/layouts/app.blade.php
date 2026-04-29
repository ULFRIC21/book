<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Книжный клуб') }}</title>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="club-shell">
<div id="app">
    <header class="club-header">
        <div class="container">
            <nav class="club-nav">
                <a class="club-brand" href="{{ route('books.index') }}">
                    <span class="club-brand-mark">П</span>
                    <span>
                        <span class="club-brand-title">Книжный клуб</span>
                        <span class="club-brand-subtitle">Каталог книг, вишлисты, рецензии, обсуждения глав</span>
                    </span>
                </a>

                <div class="club-links">
                    <a href="{{ route('books.index') }}" class="club-link {{ request()->routeIs('books.*') ? 'is-active' : '' }}">Каталог</a>
                    <a href="{{ route('authors.index') }}" class="club-link {{ request()->routeIs('authors.*') ? 'is-active' : '' }}">Авторы</a>
                    <a href="{{ route('genres.index') }}" class="club-link {{ request()->routeIs('genres.*') ? 'is-active' : '' }}">Жанры</a>
                    @auth
                        <a href="{{ route('wishlist.show') }}" class="club-link {{ request()->routeIs('wishlist.*') ? 'is-active' : '' }}">Вишлист</a>
                        <a href="{{ route('favorites.index') }}" class="club-link {{ request()->routeIs('favorites.*') ? 'is-active' : '' }}">Избранное</a>
                        <a href="{{ route('checkout.create') }}" class="club-link {{ request()->routeIs('checkout.*', 'orders.*') ? 'is-active' : '' }}">Клуб</a>
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.index') }}" class="club-link {{ request()->routeIs('admin.*') ? 'is-active' : '' }}">Админка</a>
                        @endif
                    @endauth
                </div>

                <div class="club-auth">
                    @guest
                        <a href="{{ route('login') }}" class="club-button club-button-secondary">Войти</a>
                        <a href="{{ route('register') }}" class="club-button">Войти в клуб</a>
                    @else
                        <span class="club-user">{{ Auth::user()->name }}</span>
                        <a href="{{ route('home') }}" class="club-link">Кабинет</a>
                        <a href="{{ route('logout') }}" class="club-link"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Выйти</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    @endguest
                </div>
            </nav>
        </div>
    </header>

    <main class="club-main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-grid">
            <div class="footer-column">
                <div class="footer-title">Книжный клуб</div>
                <a href="{{ route('books.index') }}" class="footer-link">Каталог книг</a>
                <a href="{{ route('wishlist.show') }}" class="footer-link">Вишлисты</a>
                <a href="{{ route('books.index') }}" class="footer-link">Рецензии</a>
                <a href="{{ route('books.index') }}" class="footer-link">Обсуждения глав</a>
            </div>
            <div class="footer-column">
                <div class="footer-title">Навигация</div>
                <a href="{{ route('authors.index') }}" class="footer-link">Авторы</a>
                <a href="{{ route('genres.index') }}" class="footer-link">Жанры</a>
                <a href="{{ route('home') }}" class="footer-link">Кабинет</a>
                <a href="{{ route('checkout.create') }}" class="footer-link">Клуб</a>
            </div>
            <div class="footer-column">
                <div class="footer-title">Для участника</div>
                <a href="{{ route('register') }}" class="footer-link">Регистрация</a>
                <a href="{{ route('login') }}" class="footer-link">Войти</a>
                <a href="{{ route('wishlist.show') }}" class="footer-link">Мой список</a>
                <a href="{{ route('books.index') }}" class="footer-link">Подборки</a>
            </div>
            <div class="footer-column">
                <div class="footer-title">О проекте</div>
                <a href="{{ route('pages.show', 'about') }}" class="footer-link">О клубе</a>
                <a href="{{ route('pages.show', 'privacy') }}" class="footer-link">Политика</a>
                <a href="{{ route('pages.show', 'contacts') }}" class="footer-link">Контакты</a>
                <a href="{{ route('pages.show', 'faq') }}" class="footer-link">FAQ</a>
            </div>
        </div>
        <div class="footer-bottom">© 2026 Книжный клуб (каталог книг, вишлисты, рецензии, обсуждения глав).</div>
    </footer>
</div>
</body>
</html>
