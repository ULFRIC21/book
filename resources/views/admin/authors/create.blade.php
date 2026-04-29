@extends('layouts.app')

@section('content')
<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <a href="{{ route('admin.index') }}" class="club-link" style="color:#5a3df0;">← Админка</a>
        <h1 class="section-title mt-3">Новый автор</h1>
        <form method="POST" action="{{ route('admin.authors.store') }}" class="panel mt-3">
            @csrf
            <label class="section-copy d-block">Имя<input class="form-control mt-1" name="name" value="{{ old('name') }}" required></label>
            <label class="section-copy d-block mt-3">Биография<textarea class="form-control mt-1" name="bio" rows="6">{{ old('bio') }}</textarea></label>
            <button class="club-button mt-3" type="submit">Создать</button>
        </form>
    </div>
</section>
@endsection
