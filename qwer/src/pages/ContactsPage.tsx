import { Section, PageHero } from "../components/Layout";

export default function ContactsPage() {
  return (
    <>
      <PageHero
        eyebrow="Контакты"
        title="Напишите нам"
        subtitle="Вопросы по клубам, предложения книг, обратная связь — всё сюда."
        variant="black"
      />

      <Section variant="purple">
        <div className="grid md:grid-cols-2 gap-10">
          <div>
            <h2 className="font-display text-4xl mb-6">Связаться с нами</h2>
            <ul className="space-y-3 text-lg text-[#14121f]">
              <li><span className="text-[#5a3df0]">Email:</span> hello@prochitat.club</li>
              <li><span className="text-[#5a3df0]">Telegram:</span> @prochitat_club</li>
              <li><span className="text-[#5a3df0]">Адрес:</span> Москва, ул. Книжная, 1</li>
              <li><span className="text-[#5a3df0]">Часы:</span> пн–пт, 11:00–19:00</li>
            </ul>
          </div>
          <form onSubmit={(e) => e.preventDefault()} className="bg-white border border-[#d8ccff] p-8 space-y-4">
            <input placeholder="Имя" className="w-full bg-[#fafaff] border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]" />
            <input placeholder="Email" className="w-full bg-[#fafaff] border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]" />
            <textarea rows={5} placeholder="Сообщение" className="w-full bg-[#fafaff] border border-[#d8ccff] px-4 py-3 outline-none focus:border-[#7c5cff]" />
            <button className="px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">Отправить</button>
          </form>
        </div>
      </Section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Социальные сети</h2>
        <div className="grid md:grid-cols-4 gap-4">
          {["Telegram", "VK", "YouTube", "Boosty"].map((s) => (
            <div key={s} className="bg-white border border-[#d8ccff] p-6 text-center">
              <div className="font-display text-2xl">{s}</div>
              <div className="text-sm text-[#3a3450] mt-1">@prochitat</div>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Сотрудничество</h2>
        <p className="text-gray-300 max-w-2xl mb-6 leading-relaxed">
          Если вы издательство, библиотека или книжный магазин — напишите нам, мы открыты к партнёрствам.
        </p>
        <div className="grid md:grid-cols-3 gap-6">
          {[
            ["Для издательств", "Презентации новых книг, кураторские подборки, лекции авторов."],
            ["Для библиотек", "Совместные книжные клубы офлайн и подключение к каталогу."],
            ["Для магазинов", "Коллаборации, скидки для участников клуба."],
          ].map(([t, d]) => (
            <div key={t} className="border border-[#231d3a] p-6">
              <div className="font-display text-2xl mb-2">{t}</div>
              <p className="text-gray-300">{d}</p>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Реквизиты</h2>
        <div className="border border-[#231d3a] p-6 max-w-3xl text-gray-300 space-y-2">
          <div>ООО «ПроЧитать»</div>
          <div>ИНН 7700123456</div>
          <div>ОГРН 1234567890123</div>
          <div>Адрес: Москва, ул. Книжная, 1, оф. 12</div>
        </div>
      </Section>
    </>
  );
}
