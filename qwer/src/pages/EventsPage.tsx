import { Link } from "react-router-dom";
import { Section, PageHero } from "../components/Layout";
import { events } from "../data";

export default function EventsPage() {
  return (
    <>
      <PageHero
        eyebrow="События"
        title="Встречи, лекции, свопы"
        subtitle="Онлайн и офлайн мероприятия клуба ПроЧитать."
        variant="black"
      />

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Ближайшие</h2>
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

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Архив событий</h2>
        <div className="bg-white border border-[#d8ccff] divide-y divide-[#d8ccff]">
          {[
            ["12 апреля 2026", "Встреча клуба «Магический реализм»", "Москва"],
            ["28 марта 2026", "Лекция: Кафка и бюрократия", "Онлайн"],
            ["15 марта 2026", "Книжный своп", "Санкт-Петербург"],
            ["1 марта 2026", "Открытое чтение «Норвежский лес»", "Онлайн"],
          ].map(([d, t, p]) => (
            <div key={d} className="p-5 flex flex-col md:flex-row md:items-center justify-between">
              <div>
                <div className="text-xs text-[#5a3df0]">{d}</div>
                <div className="font-medium">{t}</div>
              </div>
              <div className="text-sm text-[#3a3450]">{p}</div>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Предложить событие</h2>
        <form onSubmit={(e) => e.preventDefault()} className="grid md:grid-cols-2 gap-4 max-w-3xl">
          <input
            placeholder="Название"
            className="md:col-span-2 bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-[#7c5cff]"
          />
          <input
            placeholder="Дата"
            className="bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-[#7c5cff]"
          />
          <input
            placeholder="Место (или Онлайн)"
            className="bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-[#7c5cff]"
          />
          <textarea
            rows={4}
            placeholder="Краткое описание"
            className="md:col-span-2 bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-[#7c5cff]"
          />
          <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0] md:w-fit">Отправить</button>
        </form>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Подписка на события</h2>
        <div className="border border-[#231d3a] p-8 max-w-2xl">
          <p className="text-gray-300 mb-4">
            Раз в неделю присылаем письмо со списком ближайших встреч клуба. Без рекламы.
          </p>
          <form onSubmit={(e) => e.preventDefault()} className="flex gap-3">
            <input
              type="email"
              placeholder="Email"
              className="flex-1 bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-[#7c5cff]"
            />
            <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">Подписаться</button>
          </form>
        </div>
      </Section>
    </>
  );
}
