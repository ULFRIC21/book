import { Link, useParams } from "react-router-dom";
import { Section } from "../components/Layout";
import { discussions } from "../data";

export default function DiscussionPage() {
  const { id } = useParams();
  const d = discussions.find((x) => x.id === id);
  if (!d) {
    return (
      <Section variant="purple">
        <h1 className="font-display text-4xl">Обсуждение не найдено</h1>
        <Link to="/discussions" className="text-[#5a3df0] underline">К обсуждениям</Link>
      </Section>
    );
  }
  return (
    <>
      <section className="bg-grid-purple">
        <div className="max-w-4xl mx-auto px-6 py-20">
          <Link to="/discussions" className="text-[#5a3df0] text-sm">← Все обсуждения</Link>
          <div className="text-xs uppercase tracking-widest text-[#5a3df0] mt-4">{d.book}</div>
          <h1 className="font-display text-4xl md:text-5xl mt-3">{d.chapter}</h1>
          <div className="mt-4 text-[#3a3450]">Запустил(а) {d.author} · {d.date}</div>
        </div>
      </section>

      <Section variant="purple">
        <div className="bg-white border border-[#d8ccff] p-8 max-w-4xl">
          <div className="flex gap-4">
            <div className="w-12 h-12 bg-[#efeaff] text-[#5a3df0] flex items-center justify-center font-medium">
              {d.author[0]}
            </div>
            <div>
              <div className="font-medium">{d.author}</div>
              <div className="text-xs text-[#5a3df0]">{d.date}</div>
              <p className="mt-3 text-[#14121f] leading-relaxed">{d.text}</p>
            </div>
          </div>
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-3xl mb-8">Ответы ({d.replies})</h2>
        <div className="space-y-4 max-w-4xl">
          {[
            ["Илья Модератор", "Поддерживаю. Особенно про язык — это ключ к главе."],
            ["Мария Линк", "А мне кажется, тут важнее то, что Уинстон вообще решился взять перо."],
            ["Артём Песок", "Перечитывал и понял, что начало куда более тревожное, чем кажется в первый раз."],
            ["Денис Тихий", "Хочется сравнить эту сцену с дневниковыми сценами у Замятина."],
          ].map(([n, t]) => (
            <div key={n} className="border border-[#231d3a] p-5">
              <div className="font-medium">{n}</div>
              <p className="text-gray-300 mt-2">{t}</p>
            </div>
          ))}
        </div>

        <form onSubmit={(e) => e.preventDefault()} className="mt-10 flex gap-3 max-w-4xl">
          <input
            placeholder="Ваш ответ"
            className="flex-1 bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 focus:border-[#7c5cff] outline-none"
          />
          <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">Ответить</button>
        </form>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-3xl mb-8">Другие обсуждения этой книги</h2>
        <div className="grid md:grid-cols-2 gap-4">
          {discussions.filter((x) => x.book === d.book && x.id !== d.id).map((x) => (
            <Link key={x.id} to={`/discussions/${x.id}`} className="border border-[#231d3a] p-5 hover:border-[#7c5cff]">
              <div className="text-xs text-[#b9a6ff]">{x.chapter}</div>
              <div className="font-medium mt-2">{x.author}</div>
              <p className="text-gray-300 mt-1 line-clamp-2">{x.text}</p>
            </Link>
          ))}
        </div>
      </Section>
    </>
  );
}
