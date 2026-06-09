import { useEffect, useMemo, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { Search, SlidersHorizontal, X } from 'lucide-react';
import type { Filters, Product } from '../types';
import { fetchProducts } from '../lib/api';
import { ProductCardList } from '../components/ProductCard';
import { useUserStore } from '../stores/userStore';

const TAB_DEFS: { id: Filters['type']; label: string }[] = [
  { id: 'all', label: 'Te gjitha' },
  { id: 'phones', label: 'Telefona' },
  { id: 'accessories', label: 'Aksesore' },
];

const DEFAULT_FILTERS: Filters = { type: 'all', os: [], years: [], brands: [], maxPrice: 300000 };

export default function CatalogPage() {
  const [searchParams, setSearchParams] = useSearchParams();
  const userId = useUserStore((s) => s.selectedUserId);
  const initialType = (searchParams.get('type') as Filters['type']) || 'all';

  const [filters, setFilters] = useState<Filters>({ ...DEFAULT_FILTERS, type: initialType });
  const [search, setSearch] = useState('');
  const [products, setProducts] = useState<Product[]>([]);
  const [showModal, setShowModal] = useState(false);
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    let alive = true;
    setLoading(true);
    const params: Record<string, any> = {};
    if (filters.type === 'phones') params.category = 'phones';
    if (filters.type === 'accessories') params.category = 'accessories';
    if (filters.maxPrice) params.max_price = filters.maxPrice;
    if (filters.os.length === 1) params.os = filters.os[0];
    if (filters.brands.length === 1) params.brand = filters.brands[0];
    if (filters.years.length === 1) params.year = filters.years[0];
    fetchProducts(params)
      .then((data) => {
        if (!alive) return;
        let filtered = data;
        if (filters.os.length > 1) filtered = filtered.filter((p) => p.os && filters.os.includes(p.os));
        if (filters.brands.length > 1) filtered = filtered.filter((p) => filters.brands.includes(p.brand));
        if (filters.years.length > 1) filtered = filtered.filter((p) => p.year && filters.years.includes(p.year));
        setProducts(filtered);
      })
      .finally(() => alive && setLoading(false));
    return () => {
      alive = false;
    };
  }, [filters, userId]);

  useEffect(() => {
    if (filters.type !== initialType) {
      const sp = new URLSearchParams(searchParams);
      if (filters.type === 'all') sp.delete('type');
      else sp.set('type', filters.type);
      setSearchParams(sp, { replace: true });
    }
  }, [filters.type]); // eslint-disable-line react-hooks/exhaustive-deps

  const visible = useMemo(() => {
    if (!search.trim()) return products;
    const q = search.trim().toLowerCase();
    return products.filter((p) => `${p.brand} ${p.name}`.toLowerCase().includes(q));
  }, [products, search]);

  const brandsAvailable = useMemo(() => {
    const set = new Set<string>();
    products.forEach((p) => set.add(p.brand));
    return Array.from(set).sort();
  }, [products]);

  return (
    <div className="px-4 py-4 space-y-4">
      <div>
        <h1 className="font-display font-extrabold text-2xl">Te gjitha produktet</h1>
      </div>

      <div className="flex items-center gap-2">
        <div className="flex-1 input flex items-center gap-2">
          <Search size={16} className="text-ink-soft" />
          <input
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            placeholder="Kerko..."
            className="flex-1 bg-transparent outline-none text-sm"
          />
        </div>
        <button
          onClick={() => setShowModal(true)}
          className="w-12 h-12 rounded-xl bg-primary text-white flex items-center justify-center shadow-soft"
          aria-label="Filtro"
        >
          <SlidersHorizontal size={18} />
        </button>
      </div>

      <div className="flex gap-2 -mx-1 overflow-x-auto no-scrollbar px-1">
        {TAB_DEFS.map((t) => {
          const active = filters.type === t.id;
          return (
            <button
              key={t.id}
              onClick={() => setFilters((f) => ({ ...f, type: t.id }))}
              className={`chip whitespace-nowrap ${
                active ? 'bg-primary text-white border-primary' : 'bg-white text-ink-soft border-ink/10'
              }`}
            >
              {t.label}
            </button>
          );
        })}
      </div>

      <div className="space-y-3">
        {loading && <p className="text-center text-ink-soft text-sm py-6">Duke ngarkuar...</p>}
        {!loading && visible.length === 0 && (
          <p className="text-center text-ink-soft text-sm py-12">Asnje produkt nuk u gjet.</p>
        )}
        {visible.map((p) => (
          <ProductCardList key={p.id} product={p} />
        ))}
      </div>

      {showModal && (
        <FilterModal
          initial={filters}
          brands={brandsAvailable}
          onCancel={() => setShowModal(false)}
          onApply={(f) => {
            setFilters(f);
            setShowModal(false);
          }}
        />
      )}
    </div>
  );
}

function FilterModal({
  initial,
  brands,
  onApply,
  onCancel,
}: {
  initial: Filters;
  brands: string[];
  onApply: (f: Filters) => void;
  onCancel: () => void;
}) {
  const [draft, setDraft] = useState<Filters>(initial);

  const toggleArr = <T,>(arr: T[], v: T): T[] => (arr.includes(v) ? arr.filter((x) => x !== v) : [...arr, v]);

  const Chip = ({ active, label, onClick }: { active: boolean; label: string; onClick: () => void }) => (
    <button
      onClick={onClick}
      className={`chip ${active ? 'bg-primary text-white border-primary' : 'bg-primary-light/50 text-primary border-transparent'}`}
    >
      {label}
    </button>
  );

  return (
    <div className="fixed inset-0 z-50 flex items-end justify-center bg-black/40">
      <div className="w-full max-w-[440px] bg-white rounded-t-3xl p-5 max-h-[85vh] overflow-y-auto">
        <div className="flex items-center justify-between mb-4">
          <h2 className="font-display font-bold text-lg">Filtro</h2>
          <button onClick={onCancel} className="w-9 h-9 rounded-full bg-primary-light text-primary flex items-center justify-center">
            <X size={16} />
          </button>
        </div>

        <Section title="Tipi">
          <div className="flex gap-2 flex-wrap">
            {TAB_DEFS.map((t) => (
              <Chip key={t.id} active={draft.type === t.id} label={t.label} onClick={() => setDraft({ ...draft, type: t.id })} />
            ))}
          </div>
        </Section>

        <Section title="Sistemi operativ">
          <div className="flex gap-2 flex-wrap">
            {['Android', 'iOS'].map((os) => (
              <Chip key={os} active={draft.os.includes(os)} label={os} onClick={() => setDraft({ ...draft, os: toggleArr(draft.os, os) })} />
            ))}
          </div>
        </Section>

        <Section title="Viti">
          <div className="flex gap-2 flex-wrap">
            {[2025, 2024, 2023, 2022].map((y) => (
              <Chip
                key={y}
                active={draft.years.includes(y)}
                label={String(y)}
                onClick={() => setDraft({ ...draft, years: toggleArr(draft.years, y) })}
              />
            ))}
          </div>
        </Section>

        {brands.length > 0 && (
          <Section title="Marka">
            <div className="flex gap-2 flex-wrap">
              {brands.map((b) => (
                <Chip
                  key={b}
                  active={draft.brands.includes(b)}
                  label={b}
                  onClick={() => setDraft({ ...draft, brands: toggleArr(draft.brands, b) })}
                />
              ))}
            </div>
          </Section>
        )}

        <Section title={`Cmimi maksimal: ${(draft.maxPrice ?? 300000).toLocaleString()} L`}>
          <input
            type="range"
            min={5000}
            max={300000}
            step={5000}
            value={draft.maxPrice ?? 300000}
            onChange={(e) => setDraft({ ...draft, maxPrice: Number(e.target.value) })}
            className="w-full accent-primary"
          />
        </Section>

        <div className="flex gap-2 mt-2 pt-3 border-t border-ink/5 sticky bottom-0 bg-white">
          <button onClick={() => setDraft({ ...DEFAULT_FILTERS, type: draft.type })} className="btn-secondary flex-1">
            Rivendos
          </button>
          <button onClick={() => onApply(draft)} className="btn-primary flex-1">
            Shfaq rezultatet
          </button>
        </div>
      </div>
    </div>
  );
}

function Section({ title, children }: { title: string; children: React.ReactNode }) {
  return (
    <div className="mb-4">
      <p className="font-semibold text-sm mb-2">{title}</p>
      {children}
    </div>
  );
}
