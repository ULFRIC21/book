import { Link, useParams } from "react-router-dom";
import { Section } from "../components/Layout";
import { events } from "../data";

export default function EventPage() {
  const { id } = useParams();
  const e = events.find((x) => x.id === id);
  if (!e) {
    return (
      <Section variant="purple">
        <h1 className="font-display text-4xl">Событие не найдено</h1>
        <Link to="/events" className="text-[#5a3df0] underline">К событиям</Link>
      </Section>
    );
  }
  return (
    <>
      <section className="bg-grid-purple">
        <div className="max-w-4xl mx-auto px-6 py-20">
          <Link to="/events" className="text-[#5a3df0] text-sm">← Все события</Link>
          <div className="text-xs uppercase tracking-widest text-[#5a3df0] mt-4">{e.date} · {e.place}</div>
          <h1 className="font-display text-5xl md:text-6xl mt-3">{e.title}</h1>
          <p className="mt-6 text-lg text-[#14121f] leading-relaxed">{e.description}</p>
          <div className="mt-8 flex gap-3">
            <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">Записаться</button>
            <button className="px-6 py-3 border border-[#5a3df0] text-[#5a3df0] hover:bg-[#5a3df0] hover:text-white">Поделиться</button>
          </div>
        </div>
      </section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Программа</h2>
        <div className="bg-white border border-[#d8ccff] divide-y divide-[#d8ccff] max-w-3xl">
          {[
            ["19:00", "Сбор и приветствие"],
            ["19:15", "Короткое вступление модератора"],
            ["19:30", "Обсуждение глав по плану"],
            ["20:30", "Открытое обсуждение"],
            ["21:00", "Закрытие, объявление следующей встречи"],
          ].map(([t, d]) => (
            <div key={t} className="p-5 flex justify-between">
              <div className="text-[#5a3df0]">{t}</div>
              <div>{d}</div>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Кто придёт</h2>
        <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
          {["Анна", "Илья", "Мария", "Денис", "Артём", "Ольга", "Никита", "Кирилл"].map((n) => (
            <div key={n} className="border border-[#231d3a] p-4 flex items-center gap-3">
              <div className="w-10 h-10 bg-[#1a0f3a] text-[#b9a6ff] flex items-center justify-center">{n[0]}</div>
              <div className="text-sm">{n}</div>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Похожие события</h2>
        <div className="grid md:grid-cols-3 gap-6">
          {events.filter((x) => x.id !== e.id).map((x) => (
            <Link key={x.id} to={`/events/${x.id}`} className="border border-[#231d3a] p-6 hover:border-[#7c5cff]">
              <div className="text-xs text-[#b9a6ff]">{x.date}</div>
              <div className="font-display text-xl mt-1">{x.title}</div>
              <div className="text-sm text-gray-400 mt-2">{x.place}</div>
            </Link>
          ))}
        </div>
      </Section>
    </>
  );
}
