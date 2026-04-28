import { useState } from "react";
import { Section, PageHero } from "../components/Layout";

const faqs = [
  ["Сколько стоит участие в клубе?", "Базовая регистрация бесплатна. Платных функций пока нет."],
  ["Можно читать в своём темпе?", "Да. Клубы держат общий ритм, но никто никого не торопит."],
  ["Как добавить книгу в каталог?", "На странице каталога есть форма «Предложить книгу». Модераторы рассматривают предложения раз в неделю."],
  ["Можно ли читать офлайн?", "Можно. Мы — про обсуждения, а где вы читаете книгу — ваше дело."],
  ["Кто модераторы?", "Активные участники клуба, которые отвечают за порядок и тон обсуждений."],
  ["Я могу создать свой клуб?", "Да, на странице «Клубы». Минимум 3 участника, тема и расписание встреч."],
  ["Что делать со спойлерами?", "Использовать метку «спойлер» и предупреждать в начале комментария."],
  ["Как отписаться от рассылки?", "Внизу каждого письма есть ссылка «Отписаться»."],
];

export default function FaqPage() {
  const [open, setOpen] = useState<number | null>(0);
  return (
    <>
      <PageHero
        eyebrow="FAQ"
        title="Частые вопросы"
        subtitle="Если ответа нет — напишите нам через форму на странице «Контакты»."
      />

      <Section variant="purple">
        <div className="max-w-4xl space-y-3">
          {faqs.map(([q, a], i) => (
            <div key={i} className="bg-white border border-[#d8ccff]">
              <button
                onClick={() => setOpen(open === i ? null : i)}
                className="w-full flex justify-between items-center p-5 text-left"
              >
                <span className="font-medium">{q}</span>
                <span className="text-[#5a3df0] text-xl">{open === i ? "–" : "+"}</span>
              </button>
              {open === i && (
                <div className="px-5 pb-5 text-[#3a3450] leading-relaxed">{a}</div>
              )}
            </div>
          ))}
        </div>
      </Section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Как начать</h2>
        <ol className="space-y-4 max-w-3xl text-[#14121f] leading-relaxed list-decimal pl-6">
          <li>Зарегистрируйтесь — кнопка «Войти в клуб» в шапке.</li>
          <li>Выберите интересы — несколько жанров и темп чтения.</li>
          <li>Откройте каталог и сохраните первую книгу в вишлист.</li>
          <li>Присоединитесь к клубу или создайте свой.</li>
        </ol>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Вопросы безопасности</h2>
        <div className="grid md:grid-cols-3 gap-6">
          {[
            ["Личные данные", "Храним только email и имя. Не передаём третьим сторонам."],
            ["Модерация", "Все обсуждения проходят выборочную модерацию."],
            ["Дети", "Сайт рассчитан на пользователей 16+."],
          ].map(([t, d]) => (
            <div key={t} className="border border-[#231d3a] p-6">
              <div className="font-display text-2xl mb-2">{t}</div>
              <p className="text-gray-300">{d}</p>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Не нашли ответ?</h2>
        <form onSubmit={(e) => e.preventDefault()} className="max-w-2xl flex gap-3">
          <input
            placeholder="Ваш вопрос"
            className="flex-1 bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-[#7c5cff]"
          />
          <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">Спросить</button>
        </form>
      </Section>
    </>
  );
}
