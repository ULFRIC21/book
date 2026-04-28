import { Section, PageHero } from "../components/Layout";

export default function AboutPage() {
  return (
    <>
      <PageHero
        eyebrow="О проекте"
        title="ПроЧитать — клуб без алгоритмов"
        subtitle="Мы делаем место, где люди обсуждают книги по-настоящему: главами, цитатами и долгими разговорами."
      />

      <Section variant="purple">
        <div className="grid md:grid-cols-2 gap-10 items-start">
          <div>
            <h2 className="font-display text-4xl mb-4">Зачем мы это делаем</h2>
            <p className="text-[#14121f] text-lg leading-relaxed">
              Чтение давно стало одиноким занятием. Мы хотим вернуть ему общественную функцию — не как у соцсетей, а как у живых клубов: с ритмом, обсуждениями и постоянными участниками.
            </p>
          </div>
          <div className="bg-white border border-[#d8ccff] p-8">
            <div className="font-display text-2xl mb-3">Принципы</div>
            <ul className="space-y-3 text-[#14121f]">
              <li>· Читаем медленно</li>
              <li>· Обсуждаем главами</li>
              <li>· Не оцениваем чужой темп</li>
              <li>· Не показываем рекламу</li>
              <li>· Поддерживаем тех, кто только начал</li>
            </ul>
          </div>
        </div>
      </Section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Команда</h2>
        <div className="grid md:grid-cols-4 gap-6">
          {[
            ["Илья Соловьёв", "Основатель и модератор"],
            ["Анна Котова", "Редактор каталога"],
            ["Мария Линц", "Куратор клубов"],
            ["Денис Петров", "Разработка"],
          ].map(([n, r]) => (
            <div key={n} className="bg-white border border-[#d8ccff] p-6">
              <div className="w-16 h-16 bg-[#efeaff] text-[#5a3df0] flex items-center justify-center font-display text-2xl mb-4">
                {n[0]}
              </div>
              <div className="font-display text-xl">{n}</div>
              <div className="text-sm text-[#3a3450]">{r}</div>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Цифры</h2>
        <div className="grid md:grid-cols-4 gap-6">
          {[
            ["2 400+", "читателей"],
            ["560", "книг"],
            ["38", "клубов"],
            ["1 200", "обсуждений"],
          ].map(([n, t]) => (
            <div key={t} className="border border-[#231d3a] p-6">
              <div className="font-display text-5xl text-[#b9a6ff]">{n}</div>
              <div className="text-sm text-gray-400 mt-2">{t}</div>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">История проекта</h2>
        <div className="space-y-6 max-w-3xl text-gray-300 leading-relaxed">
          <p><span className="text-[#b9a6ff]">2024.</span> Идея появилась в маленьком книжном клубе из шести человек, которые читали Маркеса в Telegram-чате.</p>
          <p><span className="text-[#b9a6ff]">2025.</span> Первая версия сайта — простой каталог и список рецензий.</p>
          <p><span className="text-[#b9a6ff]">2026.</span> Появились обсуждения глав, клубы, события и блог. Сейчас в ПроЧитать более 2 400 участников.</p>
        </div>
      </Section>
    </>
  );
}
