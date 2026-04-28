import { Section, PageHero } from "../components/Layout";

export default function PrivacyPage() {
  return (
    <>
      <PageHero
        eyebrow="Документы"
        title="Политика конфиденциальности"
        subtitle="Коротко: мы храним минимум данных и не передаём их третьим сторонам."
        variant="black"
      />

      <Section variant="purple">
        <article className="max-w-3xl space-y-5 text-[#14121f] leading-relaxed">
          <h2 className="font-display text-3xl">1. Какие данные мы собираем</h2>
          <p>Мы храним email, имя и историю активности на сайте: какие книги вы добавили в вишлист, какие рецензии написали, в каких клубах состоите.</p>

          <h2 className="font-display text-3xl">2. Как мы их используем</h2>
          <p>Только для работы сервиса: уведомления, рекомендации и идентификация в обсуждениях.</p>

          <h2 className="font-display text-3xl">3. Cookies</h2>
          <p>Используем минимум технических cookies — для входа и сессии. Никакой рекламной аналитики.</p>
        </article>
      </Section>

      <Section variant="purple">
        <h2 className="font-display text-4xl mb-8">Ваши права</h2>
        <div className="grid md:grid-cols-3 gap-6">
          {[
            ["Удалить аккаунт", "В любой момент. Удаляются все ваши данные кроме обезличенных рецензий."],
            ["Запросить копию", "Мы вышлем все ваши данные в формате JSON в течение трёх дней."],
            ["Изменить email", "Самостоятельно в личном кабинете."],
          ].map(([t, d]) => (
            <div key={t} className="bg-white border border-[#d8ccff] p-6">
              <div className="font-display text-2xl mb-2">{t}</div>
              <p className="text-[#3a3450]">{d}</p>
            </div>
          ))}
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Условия использования</h2>
        <div className="space-y-4 max-w-3xl text-gray-300 leading-relaxed">
          <p>Регистрируясь, вы соглашаетесь соблюдать правила клуба: не оскорблять других участников, не публиковать спойлеры без предупреждения и не использовать сайт для коммерческой рассылки.</p>
          <p>Модераторы вправе ограничить доступ нарушителям без объяснения причин.</p>
          <p>Все рецензии и комментарии остаются собственностью авторов.</p>
        </div>
      </Section>

      <Section variant="black">
        <h2 className="font-display text-4xl mb-8">Связь по вопросам приватности</h2>
        <p className="text-gray-300 max-w-2xl">
          По любым вопросам о хранении данных пишите на <span className="text-[#b9a6ff]">privacy@prochitat.club</span>.
        </p>
      </Section>
    </>
  );
}
