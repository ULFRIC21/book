import { Link } from "react-router-dom";
import { Section, PageHero } from "../components/Layout";
import { discussions } from "../data";

export default function DiscussionsPage() {
  return (
    <>
      <PageHero
        eyebrow="Обсуждения глав"
        title="Глава за главой, без спешки"
        subtitle="Мы читаем вместе — но каждый в своём темпе. Здесь обсуждают конкретные главы, а не всю книгу сразу."
        variant="black"
      />

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Активные обсуждения</h2>
        <div className="bg-white border border-[#d8ccff] divide-y divide-[#d8ccff]">
          {discussions.map((d) => (
            <Link
              key={d.id}
              to={`/discussions/${d.id}`}
              className="flex flex-col md:flex-row md:items-center justify-between p-6 hover:bg-[#f4efff]"
            >
              <div className="flex gap-4 items-start flex-1">
                <div className="w-10 h-10 bg-[#efeaff] text-[#5a3df0] flex items-center justify-center shrink-0">
                  {d.author[0]}
                </div>
                <div>
                  <div className="font-medium">{d.author}</div>
                  <div className="text-xs text-[#5a3df0]">{d.date}</div>
                  <div className="text-sm text-[#3a3450]">{d.book}, {d.chapter}</div>
                  <p className="mt-2 text-[#14121f]">{d.text}</p>
                </div>
              </div>
              <div className="text-[#5a3df0] font-display text-2xl mt-3 md:mt-0 md:ml-6 shrink-0">
                {d.replies}
              </div>
            </Link>
          ))}
        </div>
      </Section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Начать обсуждение</h2>
        <form onSubmit={(e) => e.preventDefault()} className="bg-white border border-[#d8ccff] p-8 max-w-3xl space-y-4">
          <div className="grid md:grid-cols-2 gap-4">
            <input
              placeholder="Книга"
              className="bg-[#fafaff] border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]"
            />
            <input
              placeholder="Глава"
              className="bg-[#fafaff] border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]"
            />
          </div>
          <textarea
            rows={5}
            placeholder="Ваш комментарий по главе"
            className="w-full bg-[#fafaff] border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]"
          />
          <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">
            Опубликовать
          </button>
        </form>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Правила обсуждений</h2>
        <div className="grid md:grid-cols-2 gap-6">
          {[
            ["Без спойлеров вперёд", "Если пишете про следующую главу — добавьте предупреждение."],
            ["Уважайте темп", "Кто-то ещё не дочитал. Не оценочно — это нормально."],
            ["Цитируйте", "Цитата — лучший аргумент. Указывайте страницу, если можете."],
            ["Будьте людьми", "За токсичность модераторы выдают предупреждение, потом отключают доступ."],
          ].map(([t, d]) => (
            <div key={t} className="border border-[#231d3a] p-6">
              <div className="font-display text-2xl mb-2">{t}</div>
              <p className="text-gray-300">{d}</p>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Самые активные читатели</h2>
        <div className="grid md:grid-cols-3 gap-4">
          {["Анна Читатель", "Илья Модератор", "Мария Линк", "Денис Тихий", "Артём Песок", "Ольга К."].map((n, i) => (
            <div key={n} className="border border-[#231d3a] p-5 flex justify-between items-center">
              <div className="flex items-center gap-3">
                <div className="w-10 h-10 bg-[#1a0f3a] text-[#b9a6ff] flex items-center justify-center">{n[0]}</div>
                <div className="font-medium">{n}</div>
              </div>
              <div className="text-[#b9a6ff] font-display text-xl">{120 - i * 14}</div>
            </div>
          ))}
        </div>
      </Section>
    </>
  );
}
