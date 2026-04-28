import { Link, useParams } from "react-router-dom";
import { Section } from "../components/Layout";
import { posts } from "../data";

export default function PostPage() {
  const { id } = useParams();
  const p = posts.find((x) => x.id === id);
  if (!p) {
    return (
      <Section variant="purple">
        <h1 className="font-display text-4xl">Запись не найдена</h1>
        <Link to="/blog" className="text-[#5a3df0] underline">К блогу</Link>
      </Section>
    );
  }
  return (
    <>
      <section className="bg-grid-purple">
        <div className="max-w-3xl mx-auto px-6 py-20">
          <Link to="/blog" className="text-[#5a3df0] text-sm">← Все материалы</Link>
          <div className="text-xs uppercase tracking-widest text-[#5a3df0] mt-4">{p.date} · {p.readTime}</div>
          <h1 className="font-display text-5xl md:text-6xl mt-3 leading-tight">{p.title}</h1>
          <div className="mt-4 text-[#3a3450]">{p.author}</div>
        </div>
      </section>

      <Section variant="purple">
        <article className="max-w-3xl mx-auto space-y-5 text-lg text-[#14121f] leading-relaxed">
          <p>{p.excerpt}</p>
          <p>
            Это длинный материал, в котором мы разбираем тему подробно. В клубе мы обсуждали её несколько встреч подряд, и кажется, лучше один раз зафиксировать выводы, чем каждый раз начинать сначала.
          </p>
          <p>
            Главное наблюдение: чтение — это не марафон, а медленная привычка. Самое важное происходит не на странице 100 и не на последней, а в перерывах между главами, когда вы возвращаетесь к книге уже немного другим.
          </p>
          <p>
            Дальше мы расскажем о приёмах, которые помогают вернуть удовольствие от сложных книг и не бросать их на середине.
          </p>
          <h2 className="font-display text-3xl mt-10">Семь приёмов</h2>
          <ol className="list-decimal pl-6 space-y-2">
            <li>Читайте небольшими порциями — 20 страниц в день лучше, чем 200 раз в месяц.</li>
            <li>Заведите бумажный или цифровой дневник чтения.</li>
            <li>Не бойтесь возвращаться назад.</li>
            <li>Ищите голосовое прочтение, если устали глазами.</li>
            <li>Читайте вместе — это в три раза увеличивает шансы дочитать.</li>
            <li>Останавливайтесь на цитатах.</li>
            <li>Разрешите себе не дочитывать — это нормально.</li>
          </ol>
        </article>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-3xl mb-8">Комментарии</h2>
        <div className="space-y-4 max-w-3xl">
          {[
            ["Анна Читатель", "Пункт 7 — самое сложное, но и самое важное."],
            ["Денис Тихий", "Спасибо. Вернусь к «Радуге тяготения», давно лежит."],
          ].map(([n, t]) => (
            <div key={n} className="border border-[#231d3a] p-5">
              <div className="font-medium">{n}</div>
              <p className="text-gray-300 mt-1">{t}</p>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-3xl mb-8">Читайте дальше</h2>
        <div className="grid md:grid-cols-2 gap-6">
          {posts.filter((x) => x.id !== p.id).map((x) => (
            <Link key={x.id} to={`/blog/${x.id}`} className="border border-[#231d3a] p-6 hover:border-[#7c5cff]">
              <div className="text-xs text-[#b9a6ff]">{x.date}</div>
              <div className="font-display text-xl mt-2">{x.title}</div>
              <p className="text-gray-300 mt-2">{x.excerpt}</p>
            </Link>
          ))}
        </div>
      </Section>
    </>
  );
}
