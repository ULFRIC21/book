import { Link } from "react-router-dom";
import { useState } from "react";
import { Section, PageHero } from "../components/Layout";
import { books } from "../data";

export default function CatalogPage() {
  const [genre, setGenre] = useState<string>("Все");
  const [query, setQuery] = useState("");
  const genres = ["Все", ...Array.from(new Set(books.map((b) => b.genre)))];
  const filtered = books.filter(
    (b) =>
      (genre === "Все" || b.genre === genre) &&
      (b.title.toLowerCase().includes(query.toLowerCase()) ||
        b.author.toLowerCase().includes(query.toLowerCase()))
  );

  return (
    <>
      <PageHero
        eyebrow="Каталог"
        title="Книги, которые мы читаем"
        subtitle="560 томов с описаниями, рейтингами клуба и доступом к обсуждениям по главам."
      />

      <Section variant="purple">
        <div className="flex flex-col md:flex-row gap-4 mb-10">
          <input
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="Поиск по названию или автору"
            className="flex-1 bg-white border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]"
          />
          <div className="flex gap-2 flex-wrap">
            {genres.map((g) => (
              <button
                key={g}
                onClick={() => setGenre(g)}
                className={
                  "px-4 py-2 border " +
                  (genre === g
                    ? "bg-[#7c5cff] text-white border-[#7c5cff]"
                    : "border-[#d8ccff] text-[#3a3450] bg-white")
                }
              >
                {g}
              </button>
            ))}
          </div>
        </div>

        <div className="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
          {filtered.map((b) => (
            <Link
              key={b.id}
              to={`/catalog/${b.id}`}
              className="block bg-white border border-[#d8ccff] hover:border-[#7c5cff]"
            >
              <div className="h-64" style={{ background: b.cover }} />
              <div className="p-4">
                <div className="text-xs text-[#5a3df0] mb-1">{b.genre}</div>
                <div className="font-display text-xl">{b.title}</div>
                <div className="text-sm text-[#3a3450] mt-1">{b.author}, {b.year}</div>
                <div className="mt-3 flex justify-between text-sm text-[#3a3450]">
                  <span>★ {b.rating}</span>
                  <span>{b.reviews} рец.</span>
                </div>
              </div>
            </Link>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <div className="grid md:grid-cols-2 gap-10 items-center">
          <div>
            <h2 className="font-display text-4xl md:text-5xl mb-4">Не нашли свою книгу?</h2>
            <p className="text-gray-300 leading-relaxed">
              Каталог растёт каждую неделю. Предложите книгу — модераторы рассмотрят и добавят, если она подходит формату медленного клубного чтения.
            </p>
          </div>
          <form
            onSubmit={(e) => e.preventDefault()}
            className="space-y-3"
          >
            <input
              placeholder="Название"
              className="w-full bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 focus:border-[#7c5cff] outline-none"
            />
            <input
              placeholder="Автор"
              className="w-full bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 focus:border-[#7c5cff] outline-none"
            />
            <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">
              Предложить книгу
            </button>
          </form>
        </div>
      </Section>
    </>
  );
}
