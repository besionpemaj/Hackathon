import { useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { Check, GitCompare, X } from 'lucide-react';
import type { Product } from '../types';
import { fetchProduct, fetchProducts } from '../lib/api';
import { fmtPrice, specLabel } from '../lib/format';
import { useUserStore } from '../stores/userStore';

const cap = (s: string) => s.charAt(0).toUpperCase() + s.slice(1);

function buildSpecRows(products: Product[]): { group: string; key: string }[] {
  const seen = new Set<string>();
  const rows: { group: string; key: string }[] = [];
  for (const p of products) {
    if (!p.specs) continue;
    for (const [group, fields] of Object.entries(p.specs)) {
      for (const key of Object.keys(fields)) {
        const uid = `${group}||${key}`;
        if (!seen.has(uid)) {
          seen.add(uid);
          rows.push({ group, key });
        }
      }
    }
  }
  return rows;
}

export default function ComparePage() {
  const { id } = useParams();
  const userId = useUserStore((s) => s.selectedUserId);

  const [base, setBase] = useState<Product | null>(null);
  const [candidates, setCandidates] = useState<Product[]>([]);
  const [picked, setPicked] = useState<number[]>([]);
  const [pickedDetails, setPickedDetails] = useState<Product[]>([]);
  const [step, setStep] = useState<'pick' | 'compare'>('pick');

  useEffect(() => {
    if (!id) return;
    (async () => {
      const b = await fetchProduct(id);
      setBase(b);
      const list = await fetchProducts({ category: 'phones' });
      setCandidates(list.filter((p) => p.id !== b.id));
    })();
  }, [id, userId]);

  const togglePick = (pid: number) => {
    setPicked((cur) =>
      cur.includes(pid) ? cur.filter((x) => x !== pid) : cur.length < 2 ? [...cur, pid] : cur,
    );
  };

  const enterCompare = async () => {
    if (picked.length === 0) return;
    const details = await Promise.all(picked.map((pid) => fetchProduct(pid)));
    setPickedDetails(details);
    setStep('compare');
  };

  if (!base) return <p className="p-6 text-center text-ink-soft">Duke ngarkuar...</p>;

  /* ------------------------- STEP 1: picker ------------------------- */
  if (step === 'pick') {
    return (
      <div className="px-4 py-4 space-y-4">
        <div>
          <h1 className="font-display font-extrabold text-xl">Krahaso me produkte te tjera</h1>
          <p className="text-ink-soft text-sm mt-1">Zgjidh deri ne 2 produkte per t'i krahasuar.</p>
        </div>

        <div className="card p-3 flex items-center gap-3 ring-2 ring-primary">
          <div className="w-12 h-12 bg-primary-light/60 rounded-xl overflow-hidden shrink-0 flex items-center justify-center">
            {base.image_2d ? (
              <img src={base.image_2d} alt="" className="w-full h-full object-contain p-1" />
            ) : (
              <span className="font-bold text-primary">{base.brand.charAt(0).toUpperCase()}</span>
            )}
          </div>
          <div className="flex-1 min-w-0">
            <p className="text-[10px] text-primary uppercase font-bold tracking-wide">Ky produkt</p>
            <p className="font-semibold text-sm leading-tight truncate">{base.name}</p>
            <p className="text-primary font-bold text-sm">{fmtPrice(base.pricing.final_price)}</p>
          </div>
        </div>

        <p className="text-[12px] text-ink-soft">{picked.length} / 2 te zgjedhura</p>

        <div className="space-y-2">
          {candidates.map((p) => {
            const isPicked = picked.includes(p.id);
            const disabled = !isPicked && picked.length >= 2;
            return (
              <button
                key={p.id}
                onClick={() => !disabled && togglePick(p.id)}
                className={`w-full card p-3 flex items-center gap-3 text-left transition ${isPicked ? 'ring-2 ring-primary' : ''} ${disabled ? 'opacity-40' : ''}`}
              >
                <div className="w-12 h-12 bg-primary-light/60 rounded-xl overflow-hidden shrink-0 flex items-center justify-center">
                  {p.image_2d ? (
                    <img src={p.image_2d} alt="" className="w-full h-full object-contain p-1" />
                  ) : (
                    <span className="font-bold text-primary">{p.brand.charAt(0).toUpperCase()}</span>
                  )}
                </div>
                <div className="flex-1 min-w-0">
                  <p className="text-[10px] text-ink-soft uppercase tracking-wide">{p.brand}</p>
                  <p className="font-semibold text-sm leading-tight truncate">{p.name}</p>
                </div>
                {isPicked ? (
                  <div className="w-7 h-7 rounded-full bg-primary text-white flex items-center justify-center shrink-0">
                    <Check size={14} />
                  </div>
                ) : (
                  <div className="w-7 h-7 rounded-full border-2 border-ink/15 shrink-0" />
                )}
              </button>
            );
          })}
        </div>

        <button
          disabled={picked.length === 0}
          onClick={enterCompare}
          className="btn-primary w-full disabled:opacity-40 gap-2"
        >
          <GitCompare size={16} />
          Krahaso ({picked.length})
        </button>
      </div>
    );
  }

  /* ------------------------- STEP 2: spec table ------------------------- */
  const all = [base, ...pickedDetails];
  const specRows = buildSpecRows(all);

  /* Track which row index starts a new group, so we can render group headers */
  const groupStarts: Record<string, number> = {};
  specRows.forEach(({ group }, i) => {
    if (groupStarts[group] === undefined) groupStarts[group] = i;
  });

  const COL_LABEL = 'w-[92px] shrink-0';

  return (
    <div>
      {/* Sticky header with product columns */}
      <div className="sticky top-0 z-20 bg-white border-b border-ink/8 shadow-sm">
        <div className="flex items-center justify-between px-4 py-2 border-b border-ink/5">
          <div className="flex items-center gap-2">
            <GitCompare size={16} className="text-primary" />
            <span className="font-display font-bold text-[14px]">Krahasim</span>
          </div>
          <button onClick={() => setStep('pick')} className="text-xs text-primary font-semibold">
            Ndrysho
          </button>
        </div>

        <div className="flex">
          <div className={`${COL_LABEL} shrink-0`} />
          {all.map((p, i) => {
            const isBase = i === 0;
            return (
              <div
                key={p.id}
                className={`flex-1 relative py-3 px-1 flex flex-col items-center ${isBase ? 'bg-primary/[0.04]' : ''}`}
                style={{ minWidth: 0 }}
              >
                {!isBase && (
                  <button
                    onClick={() => {
                      setPicked((c) => c.filter((x) => x !== p.id));
                      setPickedDetails((c) => c.filter((x) => x.id !== p.id));
                      if (all.length - 1 <= 1) setStep('pick');
                    }}
                    className="absolute top-1.5 right-1.5 w-5 h-5 rounded-full bg-red-100 text-red-500 flex items-center justify-center"
                  >
                    <X size={10} />
                  </button>
                )}
                <div className="w-16 h-16 rounded-2xl bg-primary-light/50 overflow-hidden flex items-center justify-center mb-1">
                  {p.image_2d ? (
                    <img src={p.image_2d} alt={p.name} className="w-full h-full object-contain p-1" />
                  ) : (
                    <span className="font-bold text-primary text-lg">{p.brand.charAt(0).toUpperCase()}</span>
                  )}
                </div>
                {isBase && (
                  <span className="text-[9px] font-bold text-primary uppercase tracking-wide">Ky produkt</span>
                )}
                <p className="text-[11px] font-semibold text-center leading-tight line-clamp-2">{p.name}</p>
              </div>
            );
          })}
        </div>
      </div>

      {/* Spec rows */}
      {specRows.length === 0 ? (
        <p className="p-6 text-center text-ink-soft text-sm">Asnje specifikim per krahasim.</p>
      ) : (
        specRows.map(({ group, key }, rowIdx) => {
          const isGroupStart = groupStarts[group] === rowIdx;
          const isEven = rowIdx % 2 === 0;
          return (
            <div key={`${group}-${key}`}>
              {isGroupStart && (
                <div className="flex bg-primary/[0.06] border-t border-b border-primary/10 px-3 py-1.5">
                  <div className={`${COL_LABEL} shrink-0`} />
                  <span className="text-[10px] font-bold uppercase tracking-widest text-primary">
                    {cap(group)}
                  </span>
                </div>
              )}
              <div className={`flex ${isEven ? 'bg-white' : 'bg-gray-50/70'}`}>
                <div className={`${COL_LABEL} px-3 py-2.5 flex items-center border-r border-ink/5`}>
                  <span className="text-[11px] text-ink-soft leading-tight">{specLabel(key)}</span>
                </div>
                {all.map((p, i) => {
                  const val = (p.specs?.[group] as Record<string, string> | undefined)?.[key] ?? '—';
                  const isBase = i === 0;
                  return (
                    <div
                      key={p.id}
                      className={`flex-1 px-2 py-2.5 flex items-center ${isBase ? 'bg-primary/[0.03]' : ''}`}
                      style={{ minWidth: 0 }}
                    >
                      <span
                        className={`text-[11px] leading-snug break-words ${isBase ? 'text-primary font-semibold' : 'text-ink'}`}
                      >
                        {val}
                      </span>
                    </div>
                  );
                })}
              </div>
            </div>
          );
        })
      )}

      <div className="px-4 pt-4 pb-4">
        <Link to={`/produkti/${base.id}`} className="btn-primary w-full text-sm">
          Bli {base.name}
        </Link>
      </div>
    </div>
  );
}
