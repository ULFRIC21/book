import { Link, useParams } from "react-router-dom";
import { Section } from "../components/Layout";
import { books, reviews, discussions } from "../data";

export default function BookPage() {
  const { id } = useParams();
  const book = books.find((b) => b.id === id);
  if (!book) {
    return (
      <Section variant="purple">
        <h1 className="font-display text-4xl">Книга не найдена</h1>
        <Link to="/catalog" className="text-[#5a3df0] underline">Вернуться в каталог</Link>
      </Section>
    );
  }
  const bookReviews = reviews.filter((r) => r.book === book.title);
  const bookDiscussions = discussions.filter((d) => d.book === book.title);

  return (
    <>
      <section className="bg-grid-purple">
        <div className="max-w-7xl mx-auto px-6 py-20 grid md:grid-cols-[320px_1fr] gap-12">
          <div className="h-[460px] shadow-2xl" style={{ background: book.cover }}>
            <div className="p-8 text-white font-display text-3xl">{book.title}</div>
          </div>
          <div>
            <Link to="/catalog" className="text-[#5a3df0] text-sm">← Каталог</Link>
            <div className="text-xs uppercase tracking-widest text-[#5a3df0] mt-3">{book.genre}</div>
            <h1 className="font-display text-5xl md:text-6xl mt-2">{book.title}</h1>
            <div className="mt-2 text-lg text-[#3a3450]">{book.author}, {book.year}</div>
            <div className="mt-6 flex flex-wrap gap-6 text-sm text-[#3a3450]">
              <div><span className="text-[#5a3df0]">★</span> {book.rating}</div>
              <div>{book.pages} страниц</div>
              <div>{book.chapters} глав</div>
              <div>{book.reviews} рецензий</div>
            </div>
            <p className="mt-8 text-[#14121f] leading-relaxed text-lg max-w-2xl">{book.description}</p>
            <div className="mt-8 flex gap-3">
              <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">
                Открыть книгу
              </button>
              <button className="px-6 py-3 border border-[#5a3df0] text-[#5a3df0] hover:bg-[#5a3df0] hover:text-white">
                В вишлист
              </button>
            </div>
          </div>
        </div>
      </section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Главы</h2>
        <div className="grid md:grid-cols-2 gap-3">
          {Array.from({ length: Math.min(book.chapters, 12) }).map((_, i) => (
            <div key={i} className="bg-white border border-[#d8ccff] px-4 py-3 flex justify-between">
              <span>Глава {i + 1}</span>
              <Link to="/discussions" className="text-[#5a3df0] text-sm">обсудить →</Link>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Рецензии читателей</h2>
        {bookReviews.length === 0 ? (
          <p className="text-gray-400">Пока ни одной рецензии — будьте первым.</p>
        ) : (
          <div className="grid md:grid-cols-2 gap-6">
            {bookReviews.map((r) => (
              <Link
                key={r.id}
                to={`/reviews/${r.id}`}
                className="block border border-[#231d3a] p-6 hover:border-[#7c5cff]"
              >
                <div className="text-xs text-[#b9a6ff] mb-1">{r.date} · ★ {r.rating}</div>
                <div className="font-display text-2xl mb-2">{r.title}</div>
                <p className="text-gray-300">{r.text}</p>
                <div className="mt-3 text-sm text-gray-400">{r.author}</div>
              </Link>
            ))}
          </div>
        )}
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Обсуждение глав</h2>
        {bookDiscussions.length === 0 ? (
          <p className="text-gray-400">Тут пока пусто.</p>
        ) : (
          <div className="space-y-4">
            {bookDiscussions.map((d) => (
              <div key={d.id} className="border border-[#231d3a] p-6">
                <div className="text-xs text-[#b9a6ff]">{d.chapter} · {d.date}</div>
                <div className="font-medium mt-1">{d.author}</div>
                <p className="text-gray-300 mt-2">{d.text}</p>
              </div>
            ))}
          </div>
        )}
      </Section>
    </>
  );
}
