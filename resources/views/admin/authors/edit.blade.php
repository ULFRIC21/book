@extends('layouts.app')

@section('content')
<section class="section-purple bg-grid-purple">
    <div class="section-inner">
        <a href="{{ route('admin.index') }}" class="club-link" style="color:#5a3df0;">← Админка</a>
        <h1 class="section-title mt-3">{{ $author->name }}</h1>
        <form method="POST" action="{{ route('admin.authors.update', $author) }}" class="panel mt-3">
            @csrf
            @method('PUT')
            <label class="section-copy d-block">Имя<input class="form-control mt-1" name="name" value="{{ old('name', $author->name) }}" required></label>
            <label class="section-copy d-block mt-3">Биография<textarea class="form-control mt-1" name="bio" rows="6">{{ old('bio', $author->bio) }}</textarea></label>
            <button class="club-button mt-3" type="submit">Сохранить</button>
        </form>
        <form method="POST" action="{{ route('admin.authors.destroy', $author) }}" class="mt-3" onsubmit="return confirm('Удалить автора?');">
            @csrf
            @method('DELETE')
            <button class="club-button" type="submit" style="background:#4a1f1f; border-color:#4a1f1f;">Удалить автора</button>
        </form>
    </div>
</section>
@endsection
