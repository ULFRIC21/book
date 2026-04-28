import { Link } from "react-router-dom";
import { Section } from "../components/Layout";
import { books, reviews, discussions, events } from "../data";

export default function HomePage({ onJoin }: { onJoin: () => void }) {
  return (
    <>
      {/* HERO — purple */}
      <section className="bg-grid-purple relative overflow-hidden">
        <div className="max-w-7xl mx-auto px-6 py-24 md:py-32 grid lg:grid-cols-2 gap-12 items-center">
          <div className="relative">
            <span className="tape -top-4 left-0" />
            <div className="text-xs uppercase tracking-[0.3em] text-[#5a3df0] mb-4">
              Книжный клуб · с 2026
            </div>
            <h1 className="font-display text-5xl md:text-7xl leading-[1.05] text-[#14121f]">
              Про<span className="text-[#7c5cff]">Читать</span>
              <br />
              медленно и вместе
            </h1>
            <p className="mt-6 text-lg text-[#3a3450] max-w-xl leading-relaxed">
              Каталог книг, личные вишлисты, рецензии без снобизма и обсуждения по
              главам. Всё, что нужно, чтобы перестать читать в одиночку.
            </p>
            <div className="mt-8 flex flex-wrap gap-3">
              <button
                onClick={onJoin}
                className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]"
              >
                Войти в клуб
              </button>
              <Link
                to="/catalog"
                className="px-6 py-3 border border-[#5a3df0] text-[#5a3df0] hover:bg-[#5a3df0] hover:text-white"
              >
                Открыть каталог
              </Link>
            </div>
            <div className="mt-12 flex gap-8 text-sm text-[#3a3450]">
              <div>
                <div className="font-display text-3xl text-[#14121f]">2 400+</div>
                <div>читателей</div>
              </div>
              <div>
                <div className="font-display text-3xl text-[#14121f]">560</div>
                <div>книг в каталоге</div>
              </div>
              <div>
                <div className="font-display text-3xl text-[#14121f]">38</div>
                <div>активных клубов</div>
              </div>
            </div>
          </div>

          <div className="relative h-[440px]">
            <div
              className="absolute top-0 right-10 w-56 h-80 shadow-2xl"
              style={{ background: books[0].cover }}
            >
              <div className="p-6 text-white font-display text-2xl">{books[0].title}</div>
            </div>
            <div
              className="absolute top-16 right-44 w-56 h-80 shadow-2xl rotate-[-6deg]"
              style={{ background: books[2].cover }}
            >
              <div className="p-6 text-white font-display text-2xl">{books[2].title}</div>
            </div>
            <div
              className="absolute top-32 right-72 w-56 h-80 shadow-2xl rotate-[-12deg]"
              style={{ background: books[5].cover }}
            >
              <div className="p-6 text-white font-display text-2xl">{books[5].title}</div>
            </div>
          </div>
        </div>
      </section>

      {/* О клубе — purple (вторая фиолетовая секция в паре) */}
      <Section variant="purple">
        <h2 className="font-display text-4xl md:text-5xl mb-12">О клубе</h2>
        <div className="grid md:grid-cols-3 gap-6">
          {[
            ["Каталог", "560 книг с описаниями, главами и рецензиями. От классики до новинок 2026 года."],
            ["Вишлисты", "Сохраняйте книги, делитесь подборками и подсматривайте чужие списки."],
            ["Обсуждения", "Глава за главой — без спойлеров и в своём темпе."],
          ].map(([t, d]) => (
            <div key={t} className="bg-white border border-[#d8ccff] p-8">
              <div className="font-display text-2xl mb-3">{t}</div>
              <p className="text-[#3a3450] leading-relaxed">{d}</p>
            </div>
          ))}
        </div>
      </Section>

      {/* Книги месяца — black */}
      <Section variant="black">
        <div className="flex items-end justify-between mb-12">
          <h2 className="font-display text-4xl md:text-5xl">Книги месяца</h2>
          <Link to="/catalog" className="text-[#b9a6ff] hover:text-white">Весь каталог →</Link>
        </div>
        <div className="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
          {books.slice(0, 4).map((b) => (
            <Link
              key={b.id}
              to={`/catalog/${b.id}`}
              className="block border border-[#231d3a] hover:border-[#7c5cff]"
            >
              <div className="h-64" style={{ background: b.cover }} />
              <div className="p-4">
                <div className="text-xs text-[#b9a6ff] mb-1">{b.genre}</div>
                <div className="font-display text-xl text-white">{b.title}</div>
                <div className="text-sm text-gray-400 mt-1">{b.author}</div>
              </div>
            </Link>
          ))}
        </div>
      </Section>

      {/* Рецензии — black */}
      <Section variant="black">
        <div className="flex items-end justify-between mb-12">
          <h2 className="font-display text-4xl md:text-5xl">Рецензии</h2>
          <Link to="/reviews" className="text-[#b9a6ff] hover:text-white">Все рецензии →</Link>
        </div>
        <div className="grid md:grid-cols-2 gap-6">
          {reviews.slice(0, 4).map((r) => (
            <Link
              key={r.id}
              to={`/reviews/${r.id}`}
              className="block border border-[#231d3a] p-6 hover:border-[#7c5cff]"
            >
              <div className="text-xs text-[#b9a6ff] mb-2">{r.book} · {r.date}</div>
              <div className="font-display text-2xl mb-2">{r.title}</div>
              <p className="text-gray-300 leading-relaxed line-clamp-3">{r.text}</p>
              <div className="mt-4 text-sm text-gray-400">{r.author} · ★ {r.rating}</div>
            </Link>
          ))}
        </div>
      </Section>

      {/* Обсуждения — purple */}
      <Section variant="purple">
        <div className="flex items-end justify-between mb-12">
          <h2 className="font-display text-4xl md:text-5xl">Обсуждение глав</h2>
          <Link to="/discussions" className="text-[#5a3df0] hover:underline">Все обсуждения →</Link>
        </div>
        <div className="bg-white border border-[#d8ccff] p-8 space-y-8">
          {discussions.slice(0, 3).map((d) => (
            <div key={d.id} className="flex gap-4">
              <div className="w-10 h-10 bg-[#efeaff] text-[#5a3df0] flex items-center justify-center font-medium shrink-0">
                {d.author[0]}
              </div>
              <div className="flex-1">
                <div className="font-medium">{d.author}</div>
                <div className="text-xs text-[#5a3df0]">{d.date}</div>
                <div className="text-sm text-[#3a3450] mb-2">{d.book}, {d.chapter}</div>
                <p className="text-[#14121f]">{d.text}</p>
              </div>
              <div className="text-[#5a3df0] font-display text-2xl">{d.replies}</div>
            </div>
          ))}
        </div>
      </Section>

      {/* События — purple (вторая в паре) */}
      <Section variant="purple">
        <h2 className="font-display text-4xl md:text-5xl mb-12">Ближайшие события</h2>
        <div className="grid md:grid-cols-3 gap-6">
          {events.map((e) => (
            <Link
              key={e.id}
              to={`/events/${e.id}`}
              className="block bg-white border border-[#d8ccff] p-6 hover:border-[#7c5cff]"
            >
              <div className="text-xs text-[#5a3df0] uppercase tracking-widest mb-2">{e.date}</div>
              <div className="font-display text-2xl mb-2">{e.title}</div>
              <div className="text-sm text-[#3a3450] mb-3">{e.place}</div>
              <p className="text-[#14121f] leading-relaxed">{e.description}</p>
            </Link>
          ))}
        </div>
      </Section>

      {/* CTA — black */}
      <Section variant="black">
        <div className="text-center max-w-3xl mx-auto">
          <h2 className="font-display text-4xl md:text-6xl mb-6">
            Войдите в клуб и начните читать иначе
          </h2>
          <p className="text-gray-300 text-lg mb-8">
            Бесплатная регистрация. Никакой рекламы. Только книги, обсуждения и люди, которым тоже не хватает медленного чтения.
          </p>
          <button onClick={onJoin} className="px-8 py-4 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">
            Войти в клуб
          </button>
        </div>
      </Section>
    </>
  );
}
