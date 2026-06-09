import { Link, useNavigate } from 'react-router-dom';
import { Minus, Plus, ShoppingBag, Trash2 } from 'lucide-react';
import { useCartStore } from '../stores/cartStore';
import { fmtPrice } from '../lib/format';
import SmartImage from '../components/SmartImage';

export default function CartPage() {
  const nav = useNavigate();
  const items = useCartStore((s) => s.items);
  const inc = useCartStore((s) => s.inc);
  const dec = useCartStore((s) => s.dec);
  const remove = useCartStore((s) => s.remove);
  const clear = useCartStore((s) => s.clear);
  const total = useCartStore((s) => s.total());

  if (items.length === 0) {
    return (
      <div className="px-6 py-16 text-center">
        <div className="w-20 h-20 mx-auto rounded-full bg-primary-light text-primary flex items-center justify-center mb-4">
          <ShoppingBag size={28} />
        </div>
        <h2 className="font-display font-bold text-lg">Shporta eshte bosh</h2>
        <p className="text-ink-soft text-sm mt-2 mb-6">Shfleto produktet dhe shtoji ne shporte.</p>
        <Link to="/katalog" className="btn-primary">Shko te katalogu</Link>
      </div>
    );
  }

  return (
    <div className="px-4 py-4 space-y-3">
      <div className="flex items-center justify-between">
        <h1 className="font-display font-extrabold text-2xl">Shporta</h1>
        <button onClick={clear} className="text-xs text-ink-soft underline">Pastro</button>
      </div>

      {items.map((i) => (
        <div key={i.id} className="card p-3 flex gap-3 items-center">
          <SmartImage
            src={i.image_2d}
            alt={i.name}
            brand={i.brand}
            className="w-16 h-16 rounded-xl bg-primary-light/60 shrink-0"
            imgClassName="w-full h-full object-contain p-1"
          />
          <div className="flex-1 min-w-0">
            <p className="text-[11px] text-ink-soft uppercase">{i.brand}</p>
            <p className="font-semibold text-sm leading-tight truncate">{i.name}</p>
            {(i.color || i.storage) && (
              <div className="flex items-center gap-1.5 mt-0.5 text-[11px] text-ink-soft">
                {i.color && (
                  <span className="flex items-center gap-1">
                    {i.color_hex && (
                      <span
                        className="inline-block w-2.5 h-2.5 rounded-full border border-ink/10"
                        style={{ background: i.color_hex }}
                      />
                    )}
                    {i.color}
                  </span>
                )}
                {i.color && i.storage && <span>·</span>}
                {i.storage && <span>{i.storage}</span>}
              </div>
            )}
            <p className="text-primary font-bold text-sm mt-1">{fmtPrice(i.unit_price)}</p>
          </div>
          <div className="flex flex-col items-end gap-2">
            <button onClick={() => remove(i.id)} className="text-ink-soft hover:text-red-500">
              <Trash2 size={16} />
            </button>
            <div className="flex items-center bg-primary-light rounded-full">
              <button onClick={() => dec(i.id)} className="w-7 h-7 text-primary flex items-center justify-center">
                <Minus size={14} />
              </button>
              <span className="px-2 text-sm font-semibold min-w-[20px] text-center">{i.quantity}</span>
              <button onClick={() => inc(i.id)} className="w-7 h-7 text-primary flex items-center justify-center">
                <Plus size={14} />
              </button>
            </div>
          </div>
        </div>
      ))}

      {/* Checkout — placed after items in normal flow; pb-24 on main keeps it above the nav */}
      <div className="card p-4 mt-2">
        <div className="flex items-baseline justify-between mb-3">
          <p className="text-ink-soft text-sm">Totali</p>
          <p className="font-display font-extrabold text-xl">{fmtPrice(total)}</p>
        </div>
        <button onClick={() => nav('/checkout')} className="btn-primary w-full">Vazhdo me porosine</button>
      </div>
    </div>
  );
}
