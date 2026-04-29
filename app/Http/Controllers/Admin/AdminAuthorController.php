<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminAuthorController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function create()
    {
        return view('admin.authors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:10000'],
        ]);
        $data['slug'] = $this->uniqueSlug($data['name']);

        $author = Author::query()->create($data);

        AdminLog::record($request->user(), 'author.create', Author::class, $author->id, ['name' => $author->name]);

        return redirect()->route('admin.index')->with('status', 'Автор создан.');
    }

    public function edit(Author $author)
    {
        return view('admin.authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:10000'],
        ]);
        if ($data['name'] !== $author->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $author->id);
        }

        $author->update($data);

        AdminLog::record($request->user(), 'author.update', Author::class, $author->id, ['name' => $author->name]);

        return redirect()->route('admin.index')->with('status', 'Автор обновлён.');
    }

    public function destroy(Request $request, Author $author)
    {
        $id = $author->id;
        $name = $author->name;
        $author->books()->detach();
        $author->delete();

        AdminLog::record($request->user(), 'author.delete', Author::class, $id, ['name' => $name]);

        return redirect()->route('admin.index')->with('status', 'Автор удалён.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'author';
        $slug = $base;
        $n = 2;
        while (
            Author::query()
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base . '-' . $n++;
        }

        return $slug;
    }
}
