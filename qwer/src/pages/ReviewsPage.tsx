import { Link } from "react-router-dom";
import { Section, PageHero } from "../components/Layout";
import { reviews } from "../data";

export default function ReviewsPage() {
  return (
    <>
      <PageHero
        eyebrow="Рецензии"
        title="Мнения тех, кто дочитал"
        subtitle="Без снобизма, без школьного флёра. Только живые впечатления участников клуба."
        variant="black"
      />

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Свежие рецензии</h2>
        <div className="grid md:grid-cols-2 gap-6">
          {reviews.slice(0, 4).map((r) => (
            <Link
              key={r.id}
              to={`/reviews/${r.id}`}
              className="block bg-white border border-[#d8ccff] p-6 hover:border-[#7c5cff]"
            >
              <div className="text-xs text-[#5a3df0] mb-2">{r.book} · {r.date}</div>
              <div className="font-display text-2xl mb-2">{r.title}</div>
              <p className="text-[#14121f] leading-relaxed">{r.text}</p>
              <div className="mt-4 text-sm text-[#3a3450]">{r.author} · ★ {r.rating}</div>
            </Link>
          ))}
        </div>
      </Section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Все рецензии</h2>
        <div className="space-y-4">
          {reviews.map((r) => (
            <Link
              key={r.id}
              to={`/reviews/${r.id}`}
              className="bg-white border border-[#d8ccff] p-6 flex flex-col md:flex-row gap-4 justify-between hover:border-[#7c5cff]"
            >
              <div>
                <div className="text-xs text-[#5a3df0]">{r.book}</div>
                <div className="font-display text-xl">{r.title}</div>
                <div className="text-sm text-[#3a3450]">{r.author}</div>
              </div>
              <div className="text-sm text-[#3a3450] md:text-right">
                <div>★ {r.rating}</div>
                <div>{r.date}</div>
              </div>
            </Link>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Написать рецензию</h2>
        <form onSubmit={(e) => e.preventDefault()} className="grid md:grid-cols-2 gap-6 max-w-4xl">
          <input
            placeholder="Название книги"
            className="bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 focus:border-[#7c5cff] outline-none"
          />
          <input
            placeholder="Заголовок рецензии"
            className="bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 focus:border-[#7c5cff] outline-none"
          />
          <textarea
            rows={6}
            placeholder="Что вы думаете? Без спойлеров, пожалуйста."
            className="md:col-span-2 bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 focus:border-[#7c5cff] outline-none"
          />
          <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0] md:w-fit">
            Опубликовать
          </button>
        </form>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Правила хороших рецензий</h2>
        <ol className="space-y-4 max-w-3xl text-gray-300 leading-relaxed list-decimal pl-6">
          <li>Ставьте метку «спойлер», если рассказываете о финале.</li>
          <li>Старайтесь писать о книге, а не о других читателях.</li>
          <li>Личный опыт — это хорошо. Личные оскорбления — нет.</li>
          <li>Поддерживайте тех, кто пишет рецензию впервые.</li>
        </ol>
      </Section>
    </>
  );
}
