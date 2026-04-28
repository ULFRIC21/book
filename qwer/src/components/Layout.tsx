import { Link, NavLink, useLocation } from "react-router-dom";
import { useState, type ReactNode } from "react";

const navLinks = [
  { to: "/", label: "Главная" },
  { to: "/catalog", label: "Каталог" },
  { to: "/wishlist", label: "Вишлист" },
  { to: "/reviews", label: "Рецензии" },
  { to: "/discussions", label: "Обсуждения" },
  { to: "/clubs", label: "Клубы" },
  { to: "/events", label: "События" },
  { to: "/blog", label: "Блог" },
  { to: "/about", label: "О проекте" },
  { to: "/contacts", label: "Контакты" },
];

export function Header({ onLogin, onJoin }: { onLogin: () => void; onJoin: () => void }) {
  const [open, setOpen] = useState(false);
  return (
    <header className="sticky top-0 z-40 bg-[#0a0a14] border-b border-[#231d3a]">
      <div className="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between gap-6">
        <Link to="/" className="flex items-center gap-2 shrink-0">
          <div className="w-9 h-9 bg-[#7c5cff] flex items-center justify-center">
            <span className="text-white font-bold">П</span>
          </div>
          <span className="text-white font-display text-xl">ПроЧитать</span>
        </Link>

        <nav className="hidden lg:flex items-center gap-1 flex-wrap">
          {navLinks.map((l) => (
            <NavLink
              key={l.to}
              to={l.to}
              end={l.to === "/"}
              className={({ isActive }) =>
                "px-3 py-1.5 text-sm " +
                (isActive ? "text-[#7c5cff]" : "text-gray-300 hover:text-white")
              }
            >
              {l.label}
            </NavLink>
          ))}
        </nav>

        <div className="hidden md:flex items-center gap-2 shrink-0">
          <button
            onClick={onLogin}
            className="px-4 py-2 text-sm text-white border border-[#3a2f5e] hover:border-[#7c5cff]"
          >
            Войти
          </button>
          <button
            onClick={onJoin}
            className="px-4 py-2 text-sm text-white bg-[#7c5cff] hover:bg-[#5a3df0]"
          >
            Войти в клуб
          </button>
        </div>

        <button
          onClick={() => setOpen(!open)}
          className="lg:hidden text-white text-2xl"
          aria-label="меню"
        >
          ☰
        </button>
      </div>

      {open && (
        <div className="lg:hidden bg-[#0a0a14] border-t border-[#231d3a] px-6 py-4 flex flex-col gap-2">
          {navLinks.map((l) => (
            <NavLink
              key={l.to}
              to={l.to}
              end={l.to === "/"}
              onClick={() => setOpen(false)}
              className={({ isActive }) =>
                "py-2 " + (isActive ? "text-[#7c5cff]" : "text-gray-300")
              }
            >
              {l.label}
            </NavLink>
          ))}
          <div className="flex gap-2 pt-3">
            <button onClick={onLogin} className="flex-1 px-4 py-2 text-white border border-[#3a2f5e]">
              Войти
            </button>
            <button onClick={onJoin} className="flex-1 px-4 py-2 text-white bg-[#7c5cff]">
              В клуб
            </button>
          </div>
        </div>
      )}
    </header>
  );
}

export function Footer() {
  return (
    <footer className="bg-[#050509] text-gray-400 border-t border-[#231d3a]">
      <div className="max-w-7xl mx-auto px-6 py-14 grid md:grid-cols-4 gap-10">
        <div>
          <div className="flex items-center gap-2 mb-4">
            <div className="w-9 h-9 bg-[#7c5cff] flex items-center justify-center">
              <span className="text-white font-bold">П</span>
            </div>
            <span className="text-white font-display text-xl">ПроЧитать</span>
          </div>
          <p className="text-sm leading-relaxed">
            Книжный клуб для тех, кто читает медленно, обсуждает страстно и составляет вишлисты на годы вперёд.
          </p>
        </div>
        <div>
          <h4 className="text-white mb-4">Разделы</h4>
          <ul className="space-y-2 text-sm">
            <li><Link to="/catalog" className="hover:text-white">Каталог книг</Link></li>
            <li><Link to="/wishlist" className="hover:text-white">Вишлисты</Link></li>
            <li><Link to="/reviews" className="hover:text-white">Рецензии</Link></li>
            <li><Link to="/discussions" className="hover:text-white">Обсуждения глав</Link></li>
          </ul>
        </div>
        <div>
          <h4 className="text-white mb-4">Клуб</h4>
          <ul className="space-y-2 text-sm">
            <li><Link to="/clubs" className="hover:text-white">Книжные клубы</Link></li>
            <li><Link to="/events" className="hover:text-white">События</Link></li>
            <li><Link to="/blog" className="hover:text-white">Блог</Link></li>
            <li><Link to="/authors" className="hover:text-white">Авторы</Link></li>
          </ul>
        </div>
        <div>
          <h4 className="text-white mb-4">Связь</h4>
          <ul className="space-y-2 text-sm">
            <li><Link to="/contacts" className="hover:text-white">Контакты</Link></li>
            <li><Link to="/faq" className="hover:text-white">FAQ</Link></li>
            <li><Link to="/privacy" className="hover:text-white">Политика</Link></li>
            <li><Link to="/about" className="hover:text-white">О проекте</Link></li>
          </ul>
        </div>
      </div>
      <div className="border-t border-[#231d3a] py-6 text-center text-xs text-gray-500">
        © 2026 ПроЧитать. Книжный клуб без лишних движений.
      </div>
    </footer>
  );
}

/**
 * Section — alternates purple / black background.
 * variant 'auto' uses index parity.
 */
export function Section({
  variant,
  children,
  className = "",
}: {
  variant: "purple" | "black";
  children: ReactNode;
  className?: string;
}) {
  const base =
    variant === "purple"
      ? "bg-grid-purple text-[#14121f]"
      : "bg-grid-black text-white";
  return (
    <section className={`w-full ${base} ${className}`}>
      <div className="max-w-7xl mx-auto px-6 py-20">{children}</div>
    </section>
  );
}

/**
 * AlternatingSections — wraps children, every 2 children switch background.
 * Each child is a "block". Two blocks share a color, then it flips.
 */
export function AlternatingSections({ blocks }: { blocks: { title?: string; content: ReactNode }[] }) {
  return (
    <>
      {blocks.map((b, i) => {
        const groupIndex = Math.floor(i / 2);
        const variant: "purple" | "black" = groupIndex % 2 === 0 ? "purple" : "black";
        return (
          <Section key={i} variant={variant}>
            {b.title && (
              <h2 className={"font-display text-4xl md:text-5xl mb-8 " + (variant === "black" ? "text-white" : "text-[#14121f]")}>
                {b.title}
              </h2>
            )}
            {b.content}
          </Section>
        );
      })}
    </>
  );
}

export function PageHero({
  eyebrow,
  title,
  subtitle,
  variant = "purple",
}: {
  eyebrow?: string;
  title: string;
  subtitle?: string;
  variant?: "purple" | "black";
}) {
  const isBlack = variant === "black";
  return (
    <section className={isBlack ? "bg-grid-black" : "bg-grid-purple"}>
      <div className="max-w-7xl mx-auto px-6 py-24 md:py-32 relative">
        <span className="tape left-6 top-10" />
        {eyebrow && (
          <div className={"text-sm uppercase tracking-widest mb-4 " + (isBlack ? "text-[#b9a6ff]" : "text-[#5a3df0]")}>
            {eyebrow}
          </div>
        )}
        <h1
          className={
            "font-display text-5xl md:text-7xl leading-[1.05] max-w-4xl " +
            (isBlack ? "text-white" : "text-[#14121f]")
          }
        >
          {title}
        </h1>
        {subtitle && (
          <p
            className={
              "mt-6 max-w-2xl text-lg leading-relaxed " +
              (isBlack ? "text-gray-300" : "text-[#3a3450]")
            }
          >
            {subtitle}
          </p>
        )}
      </div>
    </section>
  );
}

/* Modal for auth */
export function AuthModal({
  open,
  mode,
  onClose,
  onSwitch,
}: {
  open: boolean;
  mode: "login" | "join";
  onClose: () => void;
  onSwitch: (m: "login" | "join") => void;
}) {
  const loc = useLocation();
  void loc;
  if (!open) return null;
  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70" onClick={onClose}>
      <div
        className="bg-[#0a0a14] border border-[#3a2f5e] w-full max-w-md p-8 text-white"
        onClick={(e) => e.stopPropagation()}
      >
        <div className="flex justify-between items-center mb-6">
          <h3 className="font-display text-2xl">
            {mode === "login" ? "Войти" : "Войти в клуб"}
          </h3>
          <button onClick={onClose} className="text-gray-400 text-xl">×</button>
        </div>

        <form className="space-y-4" onSubmit={(e) => { e.preventDefault(); onClose(); }}>
          {mode === "join" && (
            <input
              type="text"
              placeholder="Ваше имя"
              className="w-full bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 focus:border-[#7c5cff] outline-none"
            />
          )}
          <input
            type="email"
            placeholder="Email"
            required
            className="w-full bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 focus:border-[#7c5cff] outline-none"
          />
          <input
            type="password"
            placeholder="Пароль"
            required
            className="w-full bg-[#14121f] border border-[#3a2f5e] px-4 py-3 text-white placeholder-gray-500 focus:border-[#7c5cff] outline-none"
          />
          {mode === "join" && (
            <label className="flex items-start gap-2 text-sm text-gray-400">
              <input type="checkbox" className="mt-1" required />
              <span>Согласен с правилами клуба и обещаю не спойлерить.</span>
            </label>
          )}
          <button
            type="submit"
            className="w-full py-3 bg-[#7c5cff] hover:bg-[#5a3df0] text-white font-medium"
          >
            {mode === "login" ? "Войти" : "Стать членом клуба"}
          </button>
        </form>

        <div className="text-sm text-gray-400 mt-6 text-center">
          {mode === "login" ? (
            <>
              Ещё не в клубе?{" "}
              <button onClick={() => onSwitch("join")} className="text-[#b9a6ff] underline">
                Войти в клуб
              </button>
            </>
          ) : (
            <>
              Уже с нами?{" "}
              <button onClick={() => onSwitch("login")} className="text-[#b9a6ff] underline">
                Войти
              </button>
            </>
          )}
        </div>
      </div>
    </div>
  );
}
