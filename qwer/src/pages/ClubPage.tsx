import { Link, useParams } from "react-router-dom";
import { Section } from "../components/Layout";
import { clubs, books } from "../data";

export default function ClubPage() {
  const { id } = useParams();
  const c = clubs.find((x) => x.id === id);
  if (!c) {
    return (
      <Section variant="purple">
        <h1 className="font-display text-4xl">Клуб не найден</h1>
        <Link to="/clubs" className="text-[#5a3df0] underline">К клубам</Link>
      </Section>
    );
  }
  return (
    <>
      <section className="bg-grid-purple">
        <div className="max-w-7xl mx-auto px-6 py-20">
          <Link to="/clubs" className="text-[#5a3df0] text-sm">← Все клубы</Link>
          <h1 className="font-display text-5xl md:text-6xl mt-4">{c.name}</h1>
          <div className="mt-3 text-[#3a3450]">{c.members} участников · встречи {c.schedule}</div>
          <p className="mt-6 max-w-2xl text-lg text-[#14121f] leading-relaxed">{c.description}</p>
          <div className="mt-8 flex gap-3">
            <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">Вступить</button>
            <button className="px-6 py-3 border border-[#5a3df0] text-[#5a3df0] hover:bg-[#5a3df0] hover:text-white">Подписаться на встречи</button>
          </div>
        </div>
      </section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Что сейчас читаем</h2>
        <div className="grid md:grid-cols-3 gap-6">
          {books.slice(0, 3).map((b) => (
            <Link key={b.id} to={`/catalog/${b.id}`} className="block bg-white border border-[#d8ccff] hover:border-[#7c5cff]">
              <div className="h-56" style={{ background: b.cover }} />
              <div className="p-4">
                <div className="font-display text-xl">{b.title}</div>
                <div className="text-sm text-[#3a3450]">{b.author}</div>
              </div>
            </Link>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Расписание</h2>
        <div className="space-y-3 max-w-3xl">
          {[
            ["12 мая", "Главы 1–4, вступительное обсуждение"],
            ["19 мая", "Главы 5–9, разбор основных мотивов"],
            ["26 мая", "Главы 10–14, споры о финале"],
            ["2 июня", "Финал и итоги, выбор следующей книги"],
          ].map(([d, t]) => (
            <div key={d} className="border border-[#231d3a] p-5 flex justify-between">
              <div className="text-[#b9a6ff]">{d}</div>
              <div>{t}</div>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Участники</h2>
        <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
          {Array.from({ length: 8 }).map((_, i) => (
            <div key={i} className="border border-[#231d3a] p-4 flex items-center gap-3">
              <div className="w-10 h-10 bg-[#1a0f3a] text-[#b9a6ff] flex items-center justify-center">{String.fromCharCode(65 + i)}</div>
              <div className="text-sm">Участник №{i + 1}</div>
            </div>
          ))}
        </div>
      </Section>
    </>
  );
}
