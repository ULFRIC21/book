import { Link } from "react-router-dom";
import { Section } from "../components/Layout";

export default function NotFoundPage() {
  return (
    <>
      <Section variant="purple">
        <div className="text-center py-20">
          <div className="font-display text-9xl text-[#7c5cff]">404</div>
          <h1 className="font-display text-4xl mt-6">Страница не найдена</h1>
          <p className="mt-4 text-[#3a3450]">Возможно, вы перешли по старой ссылке. Попробуйте начать с главной.</p>
          <Link to="/" className="inline-block mt-8 px-6 py-3 bg-[#7c5cff] text-white hover:bg-[#5a3df0]">
            На главную
          </Link>
        </div>
      </Section>
      <Section variant="black">
        <div className="text-center text-gray-300">
          А пока вы здесь — посмотрите <Link to="/catalog" className="text-[#b9a6ff] underline">каталог</Link> или <Link to="/clubs" className="text-[#b9a6ff] underline">клубы</Link>.
        </div>
      </Section>
    </>
  );
}
