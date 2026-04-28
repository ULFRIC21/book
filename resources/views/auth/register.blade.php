@extends('layouts.app')

@section('content')
<section class="section-black bg-grid-black">
    <div class="section-inner">
        <div class="grid-2">
            <div>
                <div class="eyebrow">Регистрация</div>
                <h1 class="hero-title display-title" style="color:#fff; font-size:3.2rem;">Войти в клуб</h1>
                <p class="section-copy">Создайте аккаунт и участвуйте в чтениях, рецензиях и обсуждениях по главам.</p>
            </div>
            <div class="panel">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <input id="name" type="text" class="form-control dark-field @error('name') is-invalid @enderror mb-3" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Ваше имя">
                    @error('name') <span class="text-muted">{{ $message }}</span> @enderror

                    <input id="email" type="email" class="form-control dark-field @error('email') is-invalid @enderror mb-3" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email">
                    @error('email') <span class="text-muted">{{ $message }}</span> @enderror

                    <input id="password" type="password" class="form-control dark-field @error('password') is-invalid @enderror mb-3" name="password" required autocomplete="new-password" placeholder="Пароль">
                    @error('password') <span class="text-muted">{{ $message }}</span> @enderror

                    <input id="password-confirm" type="password" class="form-control dark-field mb-3" name="password_confirmation" required autocomplete="new-password" placeholder="Подтверждение пароля">

                    <button type="submit" class="club-button w-100">Стать участником</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
