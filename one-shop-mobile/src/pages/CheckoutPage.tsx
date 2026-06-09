import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Check, CheckCircle2, CreditCard, Info, MapPin, ShoppingBag, Store } from 'lucide-react';
import type { DemoUser } from '../types';
import { fetchDemoUsers } from '../lib/api';
import { useCartStore } from '../stores/cartStore';
import { useUserStore } from '../stores/userStore';
import { fmtPrice } from '../lib/format';

type PayMethod = 'card' | 'one' | 'store';

interface StoreLocation {
  id: number;
  name: string;
  address: string;
  area: string;
  hours: string;
  distance: string;
  /* fake map grid position: col 1-8, row 1-5 */
  col: number;
  row: number;
}

const STORES: StoreLocation[] = [
  { id: 1, name: 'ONE Center Tirana',   address: 'Rr. Kavajes, Nr. 12',       area: 'Tiranë',  hours: 'E Hene–E Shtune: 09:00–20:00', distance: '0.3 km', col: 4, row: 2 },
  { id: 2, name: 'ONE Qendra Tregtare', address: 'Sheshi Italia, TEG',         area: 'Tiranë',  hours: 'Cdo dite: 10:00–22:00',        distance: '0.8 km', col: 6, row: 3 },
  { id: 3, name: 'ONE Blloku',          address: 'Rr. Ismail Qemali, Nr. 34', area: 'Tiranë',  hours: 'E Hene–E Shtune: 09:00–20:00', distance: '1.4 km', col: 3, row: 4 },
  { id: 4, name: 'ONE Airport',         address: 'Rr. Nacionale, Rinas',      area: 'Tiranë',  hours: 'Cdo dite: 06:00–22:00',        distance: '4.2 km', col: 7, row: 1 },
  { id: 5, name: 'ONE Durres',          address: 'Bul. Epidamn, Nr. 8',       area: 'Durrës',  hours: 'E Hene–E Shtune: 09:00–20:00', distance: '38 km',  col: 1, row: 3 },
];

const PLAN_MONTHLY: Record<string, { label: string; cost: number }> = {
  postpaid: { label: 'ONE Smart+ · 1 999 L/muaj', cost: 1999 },
};

export default function CheckoutPage() {
  const nav = useNavigate();
  const items = useCartStore((s) => s.items);
  const total = useCartStore((s) => s.total());
  const clear = useCartStore((s) => s.clear);
  const selectedUserId = useUserStore((s) => s.selectedUserId);

  const [user, setUser] = useState<DemoUser | null>(null);
  const [method, setMethod] = useState<PayMethod>('card');
  const [selectedStore, setSelectedStore] = useState<number | null>(null);
  const [done, setDone] = useState(false);

  useEffect(() => {
    if (!selectedUserId) return;
    fetchDemoUsers().then((list) => {
      const found = list.find((u) => u.id === selectedUserId) ?? null;
      setUser(found);
      /* Postpaid users default to ONE plan; prepaid default to card */
      if (found?.plan_type === 'postpaid') setMethod('one');
      else setMethod('card');
    });
  }, [selectedUserId]);

  useEffect(() => {
    if (items.length === 0 && !done) nav('/shporta', { replace: true });
  }, [items.length, done, nav]);

  const isPostpaid = user?.plan_type === 'postpaid';

  const handleConfirm = () => {
    if (method === 'store' && !selectedStore) return;
    setDone(true);
    clear();
  };

  /* ---- SUCCESS STATE ---- */
  if (done) {
    const store = STORES.find((s) => s.id === selectedStore);
    return (
      <div className="px-6 py-16 flex flex-col items-center text-center">
        <div className="w-20 h-20 rounded-full bg-primary-light text-primary flex items-center justify-center mb-5">
          <CheckCircle2 size={40} />
        </div>
        <h2 className="font-display font-extrabold text-2xl mb-2">Porosia u dergua!</h2>
        {method === 'one' && (
          <p className="text-ink-soft text-sm leading-relaxed mb-6">
            Produkti do shtohet ne faturën tuaj te ardhshme ONE. Mund ta anulloni ne cdo kohe nga aplikacioni.
          </p>
        )}
        {method === 'store' && store && (
          <p className="text-ink-soft text-sm leading-relaxed mb-6">
            Porosia eshte gati ne <span className="font-semibold text-ink">{store.name}</span>.{' '}
            Mund ta merrni brenda 2 oresh gjate orareve te hapjes.
          </p>
        )}
        {method === 'card' && (
          <p className="text-ink-soft text-sm leading-relaxed mb-6">
            Pagesa u procesua me sukses. Do te merrni nje konfirmim se shpejti.
          </p>
        )}
        <p className="text-[11px] text-ink-soft mb-8">
          Kjo eshte nje demo — nuk eshte procesuar asnje pagese reale.
        </p>
        <button onClick={() => nav('/')} className="btn-primary w-full">
          Kthehu ne kreu
        </button>
      </div>
    );
  }

  const plan = PLAN_MONTHLY.postpaid;
  const installment = Math.ceil(total / 24);
  const newMonthly = plan.cost + installment;

  const canConfirm = method !== 'store' || selectedStore !== null;

  return (
    <div className="pb-6">
      {/* Cart strip */}
      <div className="bg-primary-light/40 px-4 py-3 border-b border-primary/10">
        <div className="flex items-center gap-2 mb-2">
          <ShoppingBag size={15} className="text-primary shrink-0" />
          <span className="text-[13px] font-semibold text-primary flex-1">
            {items.length} {items.length === 1 ? 'produkt' : 'produkte'}
          </span>
          <span className="font-display font-bold text-primary">{fmtPrice(total)}</span>
        </div>
        <div className="flex gap-2 overflow-x-auto no-scrollbar">
          {items.map((item) => (
            <div key={item.id} className="flex items-center gap-2 bg-white rounded-xl px-2.5 py-1.5 shrink-0 shadow-sm">
              {item.image_2d
                ? <img src={item.image_2d} alt="" className="w-8 h-8 object-contain" />
                : <div className="w-8 h-8 bg-primary-light rounded-lg" />}
              <div>
                <p className="text-[11px] font-semibold leading-tight">{item.name}</p>
                <p className="text-[10px] text-ink-soft">x{item.quantity} · {fmtPrice(item.unit_price)}</p>
              </div>
            </div>
          ))}
        </div>
      </div>

      <div className="px-4 pt-5 space-y-5">
        <h2 className="font-display font-bold text-[15px]">Si doni te paguani?</h2>

        {/* Payment options */}
        <div className="space-y-2">
          <PaymentOption
            selected={method === 'card'}
            onSelect={() => setMethod('card')}
            icon={<CreditCard size={20} className="text-primary" />}
            title="Kartë krediti / debiti"
            subtitle="Visa, Mastercard, Amex"
          />

          {/* ONE plan — only for postpaid users */}
          {isPostpaid && (
            <PaymentOption
              selected={method === 'one'}
              onSelect={() => setMethod('one')}
              icon={
                <div className="w-5 h-5 bg-white rounded-full flex items-center justify-center text-primary font-black text-[9px]">
                  ON
                </div>
              }
              iconBg="bg-primary"
              title="Shto ne planin tim ONE"
              subtitle="Ndaj ne keste mujore · 0% interes"
            />
          )}

          <PaymentOption
            selected={method === 'store'}
            onSelect={() => setMethod('store')}
            icon={<Store size={20} className="text-primary" />}
            title="Merr ne dyqan"
            subtitle="Paguaj kur merr · Falas"
          />
        </div>

        {/* ONE Account card */}
        {method === 'one' && isPostpaid && (
          <div className="card overflow-hidden">
            <div className="px-4 py-3 bg-gradient-to-r from-[#2a0b6b] to-primary">
              <p className="text-[10px] font-semibold uppercase tracking-widest text-white/70 mb-0.5">
                Llogaria jote ONE
              </p>
              <p className="font-display font-bold text-[15px] text-white">
                {user?.name ?? 'Perdorues demo'}
              </p>
            </div>
            <div className="px-4 py-4 space-y-3">
              <div className="flex items-center justify-between">
                <span className="text-[12px] text-ink-soft">Plani aktual</span>
                <span className="text-[12px] font-semibold">{plan.label}</span>
              </div>
              <div className="h-px bg-primary/10" />
              <div className="flex items-start justify-between">
                <div>
                  <span className="text-[12px] text-ink-soft">Kesti i pajisjes</span>
                  <p className="text-[10px] text-ink-soft mt-0.5">
                    {items[0]?.name} · 24 muaj · 0% interes
                  </p>
                </div>
                <span className="text-[12px] font-semibold text-primary">+{fmtPrice(installment)}/muaj</span>
              </div>
              <div className="h-px bg-primary/10" />
              <div className="flex items-center justify-between">
                <span className="text-[12px] font-bold">Totali i ri mujor</span>
                <span className="font-display font-bold text-[14px] text-primary-dark">
                  {fmtPrice(newMonthly)}/muaj
                </span>
              </div>
              <div className="bg-primary-light rounded-xl px-3 py-2.5 flex items-start gap-2">
                <Info size={14} className="text-primary shrink-0 mt-0.5" />
                <p className="text-[11px] text-primary leading-snug">
                  Kësti do shtohet ne faturën tuaj te ardhshme ONE automatikisht. Mund ta anulloni ne cdo kohe nga aplikacioni.
                </p>
              </div>
            </div>
          </div>
        )}

        {/* Store picker */}
        {method === 'store' && (
          <div className="space-y-3">
            <FakeMap stores={STORES} selectedId={selectedStore} />
            <p className="text-[12px] font-semibold text-ink-soft uppercase tracking-wide">
              Zgjidh nje dyqan
            </p>
            <div className="space-y-2">
              {STORES.map((s) => (
                <button
                  key={s.id}
                  onClick={() => setSelectedStore(s.id)}
                  className={`w-full card p-3 flex items-center gap-3 text-left transition-all ${
                    selectedStore === s.id ? 'ring-2 ring-primary bg-primary-light/30' : ''
                  }`}
                >
                  <div className={`w-10 h-10 rounded-full shrink-0 flex items-center justify-center ${
                    selectedStore === s.id ? 'bg-primary text-white' : 'bg-primary-light text-primary'
                  }`}>
                    <MapPin size={18} />
                  </div>
                  <div className="flex-1 min-w-0">
                    <p className="font-semibold text-[13px] leading-tight">{s.name}</p>
                    <p className="text-[11px] text-ink-soft mt-0.5">{s.address} · {s.area}</p>
                    <p className="text-[10px] text-ink-soft mt-0.5">{s.hours}</p>
                  </div>
                  <div className="text-right shrink-0">
                    <p className="text-[11px] font-semibold text-primary">{s.distance}</p>
                    {selectedStore === s.id && (
                      <div className="mt-1 flex items-center justify-end">
                        <Check size={14} className="text-primary" />
                      </div>
                    )}
                  </div>
                </button>
              ))}
            </div>
          </div>
        )}

        {/* Total + CTA */}
        <div className="pt-1">
          <div className="flex items-center justify-between mb-3 px-1">
            <span className="text-[13px] text-ink-soft">Totali</span>
            <span className="font-display font-bold text-[18px] text-primary">{fmtPrice(total)}</span>
          </div>
          <button
            onClick={handleConfirm}
            disabled={!canConfirm}
            className="btn-primary w-full py-3.5 text-[15px] gap-2 disabled:opacity-40"
          >
            {method === 'one'
              ? 'Shto ne faturën time ONE'
              : method === 'store'
              ? selectedStore
                ? `Konfirmo · ${STORES.find((s) => s.id === selectedStore)?.name}`
                : 'Zgjidh nje dyqan...'
              : 'Paguaj tani'}
          </button>
        </div>
      </div>
    </div>
  );
}

/* ------------------------------------------------------------------ */
/* Fake map component — CSS grid with dots for each store              */
/* ------------------------------------------------------------------ */
function FakeMap({ stores, selectedId }: { stores: StoreLocation[]; selectedId: number | null }) {
  return (
    <div className="relative rounded-2xl overflow-hidden bg-[#e8f0e9] h-44 w-full">
      {/* fake street grid */}
      <svg className="absolute inset-0 w-full h-full" xmlns="http://www.w3.org/2000/svg">
        {/* horizontal roads */}
        {[20, 40, 60, 80].map((pct) => (
          <line key={`h${pct}`} x1="0" y1={`${pct}%`} x2="100%" y2={`${pct}%`} stroke="#c8d8c8" strokeWidth="6" />
        ))}
        {/* vertical roads */}
        {[15, 30, 50, 70, 85].map((pct) => (
          <line key={`v${pct}`} x1={`${pct}%`} y1="0" x2={`${pct}%`} y2="100%" stroke="#c8d8c8" strokeWidth="4" />
        ))}
        {/* building blocks */}
        {[[5,5,20,15],[35,5,20,10],[60,5,20,15],[5,25,10,15],[25,25,15,15],[55,25,25,10],[85,25,10,10],
          [5,45,15,15],[30,45,20,15],[60,45,15,15],[5,65,25,15],[45,65,30,15],[80,65,15,10],
          [5,85,20,10],[35,85,25,10],[70,85,25,10]].map(([x,y,w,h],i) => (
          <rect key={i} x={`${x}%`} y={`${y}%`} width={`${w}%`} height={`${h}%`} rx="3" fill="#d4e4d4" opacity="0.7" />
        ))}
        {/* green parks */}
        <rect x="42%" y="5%" width="15%" height="18%" rx="4" fill="#b7d7b7" opacity="0.8" />
      </svg>

      {/* "You are here" dot */}
      <div className="absolute z-10" style={{ left: '50%', top: '52%', transform: 'translate(-50%,-50%)' }}>
        <div className="w-5 h-5 rounded-full bg-blue-500 border-2 border-white shadow-md flex items-center justify-center">
          <div className="w-2 h-2 rounded-full bg-white" />
        </div>
        <div className="absolute -inset-2 rounded-full bg-blue-400/20 animate-ping" />
      </div>

      {/* Store pins */}
      {stores.map((s) => {
        const left = (s.col / 9) * 100;
        const top = (s.row / 6) * 100;
        const isSelected = s.id === selectedId;
        return (
          <div
            key={s.id}
            className="absolute z-20 -translate-x-1/2 -translate-y-full"
            style={{ left: `${left}%`, top: `${top}%` }}
          >
            <div className={`flex flex-col items-center`}>
              <div className={`rounded-xl px-2 py-0.5 text-[9px] font-bold whitespace-nowrap shadow mb-0.5 transition-all ${
                isSelected ? 'bg-primary text-white scale-110' : 'bg-white text-primary'
              }`}>
                {s.name.split(' ').slice(1).join(' ') || s.name}
              </div>
              <div className={`w-2 h-2 rounded-full ${isSelected ? 'bg-primary' : 'bg-primary/60'}`} />
            </div>
          </div>
        );
      })}

      {/* map label */}
      <div className="absolute bottom-2 right-3 text-[9px] text-gray-400 font-medium">© ONE Maps</div>
    </div>
  );
}

/* ------------------------------------------------------------------ */
/* PaymentOption radio card                                            */
/* ------------------------------------------------------------------ */
function PaymentOption({
  selected,
  onSelect,
  icon,
  iconBg = 'bg-primary-light',
  title,
  subtitle,
}: {
  selected: boolean;
  onSelect: () => void;
  icon: React.ReactNode;
  iconBg?: string;
  title: string;
  subtitle: string;
}) {
  return (
    <button
      onClick={onSelect}
      className={`w-full flex items-center gap-3 p-4 rounded-2xl border-[1.6px] transition-all text-left ${
        selected ? 'bg-primary-light/50 border-primary' : 'bg-white border-ink/10'
      }`}
    >
      <div className={`w-10 h-10 rounded-2xl ${iconBg} flex items-center justify-center shrink-0`}>
        {icon}
      </div>
      <div className="flex-1 min-w-0">
        <p className="font-semibold text-[13px] leading-tight">{title}</p>
        <p className="text-[11px] text-ink-soft mt-0.5">{subtitle}</p>
      </div>
      <div className={`w-5 h-5 rounded-full border-[1.6px] shrink-0 flex items-center justify-center transition-colors ${
        selected ? 'border-primary bg-primary' : 'border-ink/20 bg-white'
      }`}>
        {selected && <div className="w-2 h-2 rounded-full bg-white" />}
      </div>
    </button>
  );
}
