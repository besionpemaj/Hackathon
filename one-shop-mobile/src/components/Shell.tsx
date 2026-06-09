import { Link, NavLink, useLocation, useNavigate } from 'react-router-dom';
import { Bell, Home, LayoutGrid, ShoppingBag, User, ArrowLeft } from 'lucide-react';
import { useCartStore } from '../stores/cartStore';

const TABS = [
  { to: '/', label: 'Kreu', icon: Home },
  { to: '/katalog', label: 'Katalog', icon: LayoutGrid },
  { to: '/shporta', label: 'Shporta', icon: ShoppingBag },
  { to: '/llogaria', label: 'Llogaria', icon: User },
];

export default function Shell({ children }: { children: React.ReactNode }) {
  const location = useLocation();
  const nav = useNavigate();
  const cartCount = useCartStore((s) => s.count());

  const isDetail = location.pathname.startsWith('/produkti/') || location.pathname.startsWith('/krahaso/');

  return (
    <div className="phone-frame flex flex-col">
      <header className="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-ink/5">
        <div className="flex items-center justify-between px-4 py-3">
          {isDetail ? (
            <button onClick={() => nav(-1)} className="w-10 h-10 rounded-full bg-primary-light text-primary flex items-center justify-center">
              <ArrowLeft size={18} />
            </button>
          ) : (
            <Link to="/llogaria" className="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-display font-bold text-sm">
              ON
            </Link>
          )}
          <div className="text-center leading-tight">
            <p className="font-display font-bold text-[15px]">ONE Shop</p>
            <p className="text-[11px] text-ink-soft">Tirana, AL</p>
          </div>
          <div className="flex items-center gap-2">
            <button className="w-10 h-10 rounded-full bg-primary-light text-primary flex items-center justify-center">
              <Bell size={18} />
            </button>
            <Link to="/shporta" className="w-10 h-10 rounded-full bg-primary-light text-primary flex items-center justify-center relative">
              <ShoppingBag size={18} />
              {cartCount > 0 && (
                <span className="absolute -top-1 -right-1 bg-primary text-white text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center">
                  {cartCount}
                </span>
              )}
            </Link>
          </div>
        </div>
      </header>

      <main className="flex-1 min-h-0 overflow-y-auto">{children}</main>

      <nav className="sticky bottom-0 bg-white border-t border-ink/5 safe-bottom">
        <div className="grid grid-cols-4">
          {TABS.map((t) => {
            const Icon = t.icon;
            return (
              <NavLink
                key={t.to}
                to={t.to}
                end={t.to === '/'}
                className={({ isActive }) =>
                  `flex flex-col items-center justify-center gap-1 py-2.5 ${
                    isActive ? 'text-primary' : 'text-ink-soft'
                  }`
                }
              >
                <Icon size={20} strokeWidth={2.2} />
                <span className="text-[11px] font-medium leading-none whitespace-nowrap">{t.label}</span>
              </NavLink>
            );
          })}
        </div>
      </nav>
    </div>
  );
}
