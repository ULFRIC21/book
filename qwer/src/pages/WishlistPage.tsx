import { Link } from "react-router-dom";
import { Section, PageHero } from "../components/Layout";
import { books } from "../data";

export default function WishlistPage() {
  const wish = books.slice(0, 5);
  return (
    <>
      <PageHero
        eyebrow="Вишлист"
        title="Книги, которые ждут своего часа"
        subtitle="Личные подборки участников клуба. Сохраняйте, копируйте, делитесь."
      />

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Мой вишлист</h2>
        <div className="grid md:grid-cols-2 gap-4">
          {wish.map((b, i) => (
            <div key={b.id} className="bg-white border border-[#d8ccff] p-5 flex gap-4">
              <div className="w-16 h-24 shrink-0" style={{ background: b.cover }} />
              <div className="flex-1">
                <div className="text-xs text-[#5a3df0]">#{i + 1} · {b.genre}</div>
                <div className="font-display text-xl">{b.title}</div>
                <div className="text-sm text-[#3a3450]">{b.author}</div>
                <div className="mt-3 flex gap-3 text-sm">
                  <Link to={`/catalog/${b.id}`} className="text-[#5a3df0]">открыть</Link>
                  <button className="text-gray-500">убрать</button>
                </div>
              </div>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Создать новый вишлист</h2>
        <form onSubmit={(e) => e.preventDefault()} className="bg-white border border-[#d8ccff] p-8 max-w-2xl space-y-4">
          <input
            placeholder="Название подборки"
            className="w-full bg-[#fafaff] border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]"
          />
          <textarea
            placeholder="Короткое описание"
            rows={3}
            className="w-full bg-[#fafaff] border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]"
          />
          <div className="flex gap-3">
            <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">
              Создать
            </button>
            <button type="button" className="px-6 py-3 border border-[#d8ccff]">
              Отмена
            </button>
          </div>
        </form>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Подборки клуба</h2>
        <div className="grid md:grid-cols-3 gap-6">
          {[
            ["Длинные книги на лето", 12, "Толстые романы для отпуска и медленного утра."],
            ["Антиутопии из ХХ века", 8, "Оруэлл, Замятин, Этвуд и другие тревожные классики."],
            ["Книги о книгах", 7, "Метатекст, библиотеки, читатели как герои."],
          ].map(([t, c, d]) => (
            <div key={String(t)} className="border border-[#231d3a] p-6">
              <div className="text-xs text-[#b9a6ff] mb-2">{c} книг</div>
              <div className="font-display text-2xl mb-2">{t}</div>
              <p className="text-gray-300">{d}</p>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Как это работает</h2>
        <div className="grid md:grid-cols-3 gap-6">
          {[
            ["1. Сохраняете", "Любая книга из каталога добавляется в вишлист одним кликом."],
            ["2. Сортируете", "Меняете порядок, делите на подборки, прячете личные."],
            ["3. Делитесь", "Открываете подборку друзьям или клубу — пусть выбирают, что читать."],
          ].map(([t, d]) => (
            <div key={t} className="border border-[#231d3a] p-6">
              <div className="font-display text-3xl text-[#b9a6ff] mb-3">{t}</div>
              <p className="text-gray-300">{d}</p>
            </div>
          ))}
        </div>
      </Section>
    </>
  );
}
