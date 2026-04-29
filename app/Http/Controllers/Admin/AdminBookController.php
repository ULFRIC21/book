<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Models\Author;
use App\Models\Book;
use App\Models\BookQuote;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBookController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function create()
    {
        return view('admin.books.create', [
            'authors' => Author::query()->orderBy('name')->get(),
            'genres' => Genre::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedBook($request);
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['created_by_user_id'] = $request->user()->id;

        $book = Book::query()->create($validated);
        $book->authors()->sync($request->input('author_ids', []));
        $book->genres()->sync($request->input('genre_ids', []));
        $this->syncQuotes($book, $request->input('quotes', []));

        AdminLog::record($request->user(), 'book.create', Book::class, $book->id, ['title' => $book->title]);

        return redirect()->route('admin.index')->with('status', 'Книга создана.');
    }

    public function edit(Book $book)
    {
        $book->load(['authors', 'genres', 'quotes']);

        return view('admin.books.edit', [
            'book' => $book,
            'authors' => Author::query()->orderBy('name')->get(),
            'genres' => Genre::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $validated = $this->validatedBook($request);
        if ($validated['title'] !== $book->title) {
            $validated['slug'] = $this->uniqueSlug($validated['title'], $book->id);
        }

        $book->update($validated);
        $book->authors()->sync($request->input('author_ids', []));
        $book->genres()->sync($request->input('genre_ids', []));
        $this->syncQuotes($book, $request->input('quotes', []));

        AdminLog::record($request->user(), 'book.update', Book::class, $book->id, ['title' => $book->title]);

        return redirect()->route('admin.index')->with('status', 'Книга обновлена.');
    }

    public function destroy(Request $request, Book $book)
    {
        $id = $book->id;
        $title = $book->title;
        $book->delete();

        AdminLog::record($request->user(), 'book.delete', Book::class, $id, ['title' => $title]);

        return redirect()->route('admin.index')->with('status', 'Книга удалена.');
    }

    private function validatedBook(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:65000'],
            'cover_path' => ['nullable', 'string', 'max:255'],
            'language' => ['nullable', 'string', 'max:32'],
            'isbn' => ['nullable', 'string', 'max:32'],
            'pages' => ['nullable', 'integer', 'min:1'],
            'price_rub' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:3'],
            'published_at' => ['nullable', 'date'],
            'author_ids' => ['nullable', 'array'],
            'author_ids.*' => ['integer', 'exists:authors,id'],
            'genre_ids' => ['nullable', 'array'],
            'genre_ids.*' => ['integer', 'exists:genres,id'],
            'quotes' => ['nullable', 'array'],
            'quotes.*.text' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['price_cents'] = $request->filled('price_rub')
            ? (int) round((float) $request->input('price_rub') * 100)
            : null;
        $validated['currency'] = strtoupper($validated['currency'] ?: 'RUB');

        unset($validated['price_rub'], $validated['author_ids'], $validated['genre_ids'], $validated['quotes']);

        return $validated;
    }

    private function syncQuotes(Book $book, array $quotes): void
    {
        $book->quotes()->delete();
        $order = 0;
        foreach ($quotes as $row) {
            $text = isset($row['text']) ? trim((string) $row['text']) : '';
            if ($text === '') {
                continue;
            }
            BookQuote::query()->create([
                'book_id' => $book->id,
                'quote_text' => $text,
                'sort_order' => $order++,
            ]);
        }
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'book';
        $slug = $base;
        $n = 2;
        while (
            Book::query()
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base . '-' . $n++;
        }

        return $slug;
    }
}
