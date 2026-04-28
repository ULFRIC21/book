import { Link, useParams } from "react-router-dom";
import { Section } from "../components/Layout";
import { reviews, books } from "../data";

export default function ReviewPage() {
  const { id } = useParams();
  const r = reviews.find((x) => x.id === id);
  if (!r) {
    return (
      <Section variant="purple">
        <h1 className="font-display text-4xl">Рецензия не найдена</h1>
        <Link to="/reviews" className="text-[#5a3df0] underline">К рецензиям</Link>
      </Section>
    );
  }
  const book = books.find((b) => b.title === r.book);
  return (
    <>
      <section className="bg-grid-purple">
        <div className="max-w-4xl mx-auto px-6 py-20">
          <Link to="/reviews" className="text-[#5a3df0] text-sm">← Все рецензии</Link>
          <div className="text-xs uppercase tracking-widest text-[#5a3df0] mt-4">
            {r.book} · ★ {r.rating} · {r.date}
          </div>
          <h1 className="font-display text-5xl md:text-6xl mt-4">{r.title}</h1>
          <div className="mt-4 text-[#3a3450]">{r.author}</div>
          <p className="mt-10 text-lg text-[#14121f] leading-relaxed">{r.text}</p>
          <p className="mt-6 text-lg text-[#14121f] leading-relaxed">
            Эта рецензия отражает личное мнение участника клуба и публикуется в рамках открытого обсуждения. Если вы хотите ответить — напишите свою рецензию или присоединяйтесь к обсуждению глав.
          </p>
        </div>
      </section>

      <Section variant="purple">
        {book && (
          <Link
            to={`/catalog/${book.id}`}
            className="bg-white border border-[#d8ccff] p-6 flex gap-6 max-w-2xl hover:border-[#7c5cff]"
          >
            <div className="w-20 h-28 shrink-0" style={{ background: book.cover }} />
            <div>
              <div className="text-xs text-[#5a3df0]">О книге</div>
              <div className="font-display text-2xl">{book.title}</div>
              <div className="text-sm text-[#3a3450]">{book.author}, {book.year}</div>
            </div>
          </Link>
        )}
      </Section>

      <Section variant="black">
        <h2 className="font-display text-3xl mb-8">Комментарии</h2>
        <div className="space-y-4">
          {[
            ["Мария Линк", "Очень точно про язык. Я тоже об этом думала."],
            ["Артём Песок", "Спасибо за рецензию, добавил книгу в вишлист."],
          ].map(([n, t]) => (
            <div key={n} className="border border-[#231d3a] p-5">
              <div className="font-medium">{n}</div>
              <p className="text-gray-300 mt-1">{t}</p>
            </div>
          ))}
        </div>
        <form onSubmit={(e) => e.preventDefault()} className="mt-8 flex gap-3">
          <input
            placeholder="Ваш комментарий"
            className="flex-1 bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 focus:border-[#7c5cff] outline-none"
          />
          <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">Отправить</button>
        </form>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-3xl mb-8">Похожие рецензии</h2>
        <div className="grid md:grid-cols-3 gap-6">
          {reviews.filter((x) => x.id !== r.id).slice(0, 3).map((x) => (
            <Link
              key={x.id}
              to={`/reviews/${x.id}`}
              className="border border-[#231d3a] p-5 hover:border-[#7c5cff]"
            >
              <div className="text-xs text-[#b9a6ff]">{x.book}</div>
              <div className="font-display text-xl mt-1">{x.title}</div>
              <div className="text-sm text-gray-400 mt-2">{x.author}</div>
            </Link>
          ))}
        </div>
      </Section>
    </>
  );
}
