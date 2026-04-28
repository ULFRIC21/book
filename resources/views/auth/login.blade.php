@extends('layouts.app')

@section('content')
<section class="section-black bg-grid-black">
    <div class="section-inner">
        <div class="grid-2">
            <div>
                <div class="eyebrow">Авторизация</div>
                <h1 class="hero-title display-title" style="color:#fff; font-size:3.2rem;">Войти</h1>
                <p class="section-copy">Вернитесь к вишлисту, рецензиям и обсуждениям клуба.</p>
            </div>
            <div class="panel">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <input id="email" type="email" class="form-control dark-field @error('email') is-invalid @enderror mb-3" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Email">
                    @error('email') <span class="text-muted">{{ $message }}</span> @enderror

                    <input id="password" type="password" class="form-control dark-field @error('password') is-invalid @enderror mb-3" name="password" required autocomplete="current-password" placeholder="Пароль">
                    @error('password') <span class="text-muted">{{ $message }}</span> @enderror

                    <label class="text-muted" style="font-size:.9rem;">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Запомнить меня
                    </label>

                    <button type="submit" class="club-button w-100 mt-3">Войти</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
