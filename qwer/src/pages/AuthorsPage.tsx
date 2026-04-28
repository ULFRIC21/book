import { Section, PageHero } from "../components/Layout";
import { books } from "../data";

export default function AuthorsPage() {
  const authors = Array.from(new Set(books.map((b) => b.author)));
  return (
    <>
      <PageHero
        eyebrow="Авторы"
        title="Те, кого мы читаем"
        subtitle="Список авторов, чьи книги обсуждаются в клубе."
      />

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">А–Я</h2>
        <div className="grid md:grid-cols-3 lg:grid-cols-4 gap-4">
          {authors.map((a) => (
            <div key={a} className="bg-white border border-[#d8ccff] p-5">
              <div className="font-display text-xl">{a}</div>
              <div className="text-sm text-[#3a3450] mt-1">
                {books.filter((b) => b.author === a).length} книг(и)
              </div>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Автор месяца</h2>
        <div className="bg-white border border-[#d8ccff] p-8 max-w-3xl">
          <div className="text-xs text-[#5a3df0] uppercase tracking-widest">Май 2026</div>
          <div className="font-display text-3xl mt-2">Габриэль Гарсиа Маркес</div>
          <p className="mt-4 text-[#14121f] leading-relaxed">
            В этом месяце мы читаем «Сто лет одиночества» — медленно, по две главы в неделю. Автор месяца — традиция клуба: один писатель, одна книга, длинное обсуждение.
          </p>
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Прошлые «авторы месяца»</h2>
        <div className="space-y-3 max-w-3xl">
          {[
            ["Апрель 2026", "Джордж Оруэлл", "1984"],
            ["Март 2026", "Михаил Булгаков", "Мастер и Маргарита"],
            ["Февраль 2026", "Харуки Мураками", "Норвежский лес"],
            ["Январь 2026", "Умберто Эко", "Имя розы"],
          ].map(([m, a, b]) => (
            <div key={m} className="border border-[#231d3a] p-5 flex justify-between">
              <div>
                <div className="text-xs text-[#b9a6ff]">{m}</div>
                <div className="font-medium mt-1">{a}</div>
              </div>
              <div className="text-gray-400 self-end">{b}</div>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Предложить автора</h2>
        <form onSubmit={(e) => e.preventDefault()} className="max-w-2xl flex gap-3">
          <input
            placeholder="Имя автора"
            className="flex-1 bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-[#7c5cff]"
          />
          <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">Предложить</button>
        </form>
      </Section>
    </>
  );
}
