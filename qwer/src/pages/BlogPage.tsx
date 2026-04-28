import { Link } from "react-router-dom";
import { Section, PageHero } from "../components/Layout";
import { posts } from "../data";

export default function BlogPage() {
  return (
    <>
      <PageHero
        eyebrow="Блог"
        title="Тексты о чтении и людях"
        subtitle="Эссе, советы и личные истории участников клуба."
      />

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Свежие материалы</h2>
        <div className="grid md:grid-cols-3 gap-6">
          {posts.map((p) => (
            <Link key={p.id} to={`/blog/${p.id}`} className="block bg-white border border-[#d8ccff] p-6 hover:border-[#7c5cff]">
              <div className="text-xs text-[#5a3df0]">{p.date} · {p.readTime}</div>
              <div className="font-display text-2xl mt-2">{p.title}</div>
              <p className="mt-3 text-[#3a3450] leading-relaxed">{p.excerpt}</p>
              <div className="mt-4 text-sm text-[#3a3450]">{p.author}</div>
            </Link>
          ))}
        </div>
      </Section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Рубрики</h2>
        <div className="flex flex-wrap gap-3">
          {["Эссе", "Советы", "Интервью", "Списки", "История книги", "Авторы"].map((t) => (
            <span key={t} className="bg-white border border-[#d8ccff] px-5 py-2">{t}</span>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Стать автором</h2>
        <p className="text-gray-300 max-w-2xl mb-6 leading-relaxed">
          Если у вас есть текст о книгах, чтении или клубной жизни — присылайте. Мы публикуем материалы участников каждую неделю.
        </p>
        <form onSubmit={(e) => e.preventDefault()} className="grid md:grid-cols-2 gap-4 max-w-3xl">
          <input
            placeholder="Имя"
            className="bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-[#7c5cff]"
          />
          <input
            placeholder="Email"
            className="bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-[#7c5cff]"
          />
          <input
            placeholder="Заголовок текста"
            className="md:col-span-2 bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-[#7c5cff]"
          />
          <textarea
            rows={5}
            placeholder="Короткое описание или сам текст"
            className="md:col-span-2 bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 outline-none focus:border-[#7c5cff]"
          />
          <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0] md:w-fit">Отправить</button>
        </form>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Самые читаемые за месяц</h2>
        <div className="space-y-3">
          {posts.map((p, i) => (
            <Link key={p.id} to={`/blog/${p.id}`} className="border border-[#231d3a] p-5 flex items-center gap-6 hover:border-[#7c5cff]">
              <div className="font-display text-3xl text-[#b9a6ff] w-10">{i + 1}</div>
              <div className="flex-1">
                <div className="font-medium">{p.title}</div>
                <div className="text-sm text-gray-400">{p.author} · {p.readTime}</div>
              </div>
            </Link>
          ))}
        </div>
      </Section>
    </>
  );
}
