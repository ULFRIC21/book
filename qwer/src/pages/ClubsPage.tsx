import { Link } from "react-router-dom";
import { Section, PageHero } from "../components/Layout";
import { clubs } from "../data";

export default function ClubsPage() {
  return (
    <>
      <PageHero
        eyebrow="Клубы"
        title="Найдите своих"
        subtitle="38 активных клубов внутри ПроЧитать. От медленных классиков до фанатов антиутопий."
      />

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Все клубы</h2>
        <div className="grid md:grid-cols-2 gap-6">
          {clubs.map((c) => (
            <Link
              key={c.id}
              to={`/clubs/${c.id}`}
              className="block bg-white border border-[#d8ccff] p-6 hover:border-[#7c5cff]"
            >
              <div className="flex justify-between items-start mb-3">
                <div className="font-display text-2xl">{c.name}</div>
                <div className="text-sm text-[#5a3df0]">{c.members} чел.</div>
              </div>
              <p className="text-[#3a3450] leading-relaxed">{c.description}</p>
              <div className="mt-4 text-sm text-[#3a3450]">Встречи: {c.schedule}</div>
            </Link>
          ))}
        </div>
      </Section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Создать свой клуб</h2>
        <div className="bg-white border border-[#d8ccff] p-8 max-w-3xl">
          <p className="text-[#3a3450] mb-6">
            Если ни один из существующих клубов не подходит — соберите собственный. Минимум 3 участника, тема, расписание встреч и желание читать.
          </p>
          <form onSubmit={(e) => e.preventDefault()} className="space-y-4">
            <input
              placeholder="Название клуба"
              className="w-full bg-[#fafaff] border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]"
            />
            <textarea
              rows={3}
              placeholder="Описание"
              className="w-full bg-[#fafaff] border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]"
            />
            <input
              placeholder="Расписание встреч"
              className="w-full bg-[#fafaff] border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]"
            />
            <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">Создать клуб</button>
          </form>
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Зачем вступать в клуб</h2>
        <div className="grid md:grid-cols-3 gap-6">
          {[
            ["Читать вместе", "Один график на всех — никто не отстаёт и не торопится."],
            ["Слышать другое мнение", "Алгоритм советует похожее. Клуб — другое."],
            ["Встречаться", "Раз в неделю — обсуждение онлайн или офлайн."],
          ].map(([t, d]) => (
            <div key={t} className="border border-[#231d3a] p-6">
              <div className="font-display text-2xl mb-2">{t}</div>
              <p className="text-gray-300">{d}</p>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Что говорят участники</h2>
        <div className="grid md:grid-cols-2 gap-6">
          {[
            ["«В клубе я наконец дочитала „Бесов“. Одна — никогда бы.»", "Анна"],
            ["«Это лучшая часть моей недели. Серьёзно.»", "Илья"],
          ].map(([q, n]) => (
            <div key={n} className="border border-[#231d3a] p-6">
              <p className="font-display text-2xl leading-snug">{q}</p>
              <div className="mt-4 text-sm text-[#b9a6ff]">— {n}</div>
            </div>
          ))}
        </div>
      </Section>
    </>
  );
}
