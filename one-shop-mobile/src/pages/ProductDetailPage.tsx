import { useEffect, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import { ChevronDown, ChevronUp, GitCompare, ShoppingBag, ShoppingCart, Star } from 'lucide-react';
import type { Product } from '../types';
import { fetchProduct } from '../lib/api';
import { fmtPercent, fmtPrice, specLabel } from '../lib/format';
import { useUserStore } from '../stores/userStore';
import { useCartStore } from '../stores/cartStore';
import SmartImage from '../components/SmartImage';

const isAccessory = (p: Product) =>
  p.category_slug === 'accessories' ||
  p.category?.toLowerCase().includes('aksesor');

export default function ProductDetailPage() {
  const { id } = useParams();
  const nav = useNavigate();
  const userId = useUserStore((s) => s.selectedUserId);
  const addToCart = useCartStore((s) => s.add);
  const [product, setProduct] = useState<Product | null>(null);
  const [added, setAdded] = useState(false);
  const [specsOpen, setSpecsOpen] = useState(false);
  const [selectedColor, setSelectedColor] = useState<string | null>(null);
  const [selectedStorage, setSelectedStorage] = useState<string | null>(null);

  useEffect(() => {
    if (!id) return;
    fetchProduct(id).then((prod) => {
      setProduct(prod);
      // Default selections so the user can buy immediately if they don't care.
      setSelectedColor(prod.colors?.[0]?.name ?? null);
      setSelectedStorage(prod.storage_options?.[0] ?? null);
    }).catch(console.error);
  }, [id, userId]);

  if (!product) return <p className="p-6 text-center text-ink-soft">Duke ngarkuar...</p>;

  const p = product.pricing;
  const showCompare = !isAccessory(product);
  const hasColors  = (product.colors?.length ?? 0) > 0;
  const hasStorage = (product.storage_options?.length ?? 0) > 0;
  const selectedColorObj = product.colors?.find((c) => c.name === selectedColor) ?? null;

  const cartPayload = () => ({
    id: product.id,
    name: product.name,
    brand: product.brand,
    image_2d: product.image_2d ?? null,
    unit_price: p.final_price,
    color: selectedColor,
    color_hex: selectedColorObj?.hex ?? null,
    storage: selectedStorage,
  });

  const handleAdd = () => {
    addToCart(cartPayload());
    setAdded(true);
    setTimeout(() => setAdded(false), 1500);
  };

  const handleBuyNow = () => {
    addToCart(cartPayload());
    nav('/checkout');
  };

  return (
    <div>
      {/* Product image hero */}
      <div className="bg-primary-light/40 px-4 pt-4 pb-6 rounded-b-[36px]">
        <SmartImage
          src={product.image_2d}
          alt={product.name}
          brand={product.brand}
          className="aspect-square mx-auto max-w-[280px] bg-white rounded-3xl shadow-soft"
          imgClassName="w-full h-full object-contain p-4"
        />
      </div>

      <div className="px-4 mt-5 space-y-4">
        {/* Name + rating */}
        <div>
          <p className="text-[11px] text-ink-soft uppercase tracking-wide">{product.brand}</p>
          <h1 className="font-display font-extrabold text-2xl leading-tight">{product.name}</h1>
          {product.rating ? (
            <div className="flex items-center gap-1 mt-1 text-[12px] text-ink-soft">
              <Star size={14} className="fill-amber-400 stroke-amber-400" />
              <span>{product.rating.toFixed(1)}</span>
              <span>({product.review_count} vleresime)</span>
            </div>
          ) : null}
        </div>

        {/* Pricing card */}
        <div className="card p-4">
          <div className="flex items-baseline justify-between">
            <div>
              <p className="text-[11px] text-ink-soft">{userId ? 'Cmimi yt' : 'Cmimi baze'}</p>
              <p className="font-display font-extrabold text-2xl text-primary">{fmtPrice(p.final_price)}</p>
            </div>
            {p.discount_percent > 0 && (
              <div className="text-right">
                <p className="text-[11px] text-ink-soft line-through">{fmtPrice(p.base_price)}</p>
                <span className="pill bg-primary-light text-primary mt-1">{fmtPercent(p.discount_percent)}</span>
              </div>
            )}
          </div>
          {!userId && (
            <p className="mt-3 pt-3 border-t border-ink/5 text-[11px] text-ink-soft text-center">
              Zgjidh nje perdorues nga{' '}
              <a href="#/llogaria" className="text-primary font-semibold underline">Llogaria</a>
              {' '}per te pare cmimin personal.
            </p>
          )}
        </div>

        {/* Variant pickers — color swatches + storage chips */}
        {(hasColors || hasStorage) && (
          <div className="card p-4 space-y-4">
            {hasColors && (
              <div>
                <div className="flex items-center justify-between mb-2">
                  <p className="font-semibold text-sm">Ngjyra</p>
                  <p className="text-[12px] text-ink-soft">{selectedColor ?? '—'}</p>
                </div>
                <div className="flex flex-wrap gap-2">
                  {product.colors!.map((c) => {
                    const active = c.name === selectedColor;
                    return (
                      <button
                        key={c.name}
                        type="button"
                        onClick={() => setSelectedColor(c.name)}
                        title={c.name}
                        aria-label={c.name}
                        aria-pressed={active}
                        className="relative w-9 h-9 rounded-full transition focus:outline-none"
                        style={{
                          background: c.hex,
                          /* Active swatch: 2px white inset + primary ring */
                          boxShadow: active
                            ? '0 0 0 2px #fff inset, 0 0 0 2px #6B21D9'
                            : '0 0 0 1px rgba(0,0,0,0.08), 0 0 0 2px #fff inset',
                        }}
                      />
                    );
                  })}
                </div>
              </div>
            )}

            {hasStorage && (
              <div>
                <div className="flex items-center justify-between mb-2">
                  <p className="font-semibold text-sm">Hapesira</p>
                  <p className="text-[12px] text-ink-soft">{selectedStorage ?? '—'}</p>
                </div>
                <div className="flex flex-wrap gap-2">
                  {product.storage_options!.map((s) => {
                    const active = s === selectedStorage;
                    return (
                      <button
                        key={s}
                        type="button"
                        onClick={() => setSelectedStorage(s)}
                        className={`px-3 py-1.5 rounded-full text-[12px] font-semibold border transition ${
                          active
                            ? 'border-primary bg-primary text-white'
                            : 'border-ink/10 bg-white text-ink hover:border-primary/40'
                        }`}
                      >
                        {s}
                      </button>
                    );
                  })}
                </div>
              </div>
            )}
          </div>
        )}

        {/* Postpaid teaser — shown only for prepaid users */}
        {product.postpaid_teaser && product.postpaid_teaser.final_price < p.final_price && (
          <div className="rounded-2xl overflow-hidden bg-gradient-to-br from-primary to-[#3b0d8a] text-white p-4">
            <p className="text-[10px] font-bold uppercase tracking-widest text-white/60 mb-1">
              Me plan Postpaid
            </p>
            <div className="flex items-center justify-between">
              <div>
                <p className="font-display font-extrabold text-xl leading-tight">
                  {fmtPrice(product.postpaid_teaser.final_price)}
                </p>
                <p className="text-white/70 text-[12px] mt-0.5">
                  Kursen {fmtPrice(p.final_price - product.postpaid_teaser.final_price)} me shume
                </p>
              </div>
              <div className="text-right">
                <span className="inline-block bg-white/20 text-white text-[11px] font-bold rounded-full px-3 py-1">
                  -{fmtPercent(product.postpaid_teaser.discount_percent)}
                </span>
                <p className="text-white/50 text-[10px] mt-1 line-through">
                  {fmtPrice(product.postpaid_teaser.base_price)}
                </p>
              </div>
            </div>
            <Link
              to="/llogaria"
              className="mt-3 block text-center bg-white/15 hover:bg-white/25 text-white text-[12px] font-semibold rounded-full py-2 transition"
            >
              Kalo ne Postpaid →
            </Link>
          </div>
        )}

        {/* Description */}
        {product.description && (
          <div>
            <p className="font-semibold text-sm mb-1">Pershkrimi</p>
            <p className="text-[13px] text-ink-soft leading-relaxed">{product.description}</p>
          </div>
        )}

        {/* Specs dropdown */}
        {product.specs && Object.keys(product.specs).length > 0 && (
          <div className="card overflow-hidden">
            <button
              onClick={() => setSpecsOpen((o) => !o)}
              className="w-full flex items-center justify-between px-4 py-3"
            >
              <span className="font-semibold text-sm">Specifikimet teknike</span>
              {specsOpen
                ? <ChevronUp size={16} className="text-ink-soft" />
                : <ChevronDown size={16} className="text-ink-soft" />}
            </button>

            {specsOpen && (
              <div className="border-t border-ink/5">
                {Object.entries(product.specs).map(([group, fields]) => (
                  <div key={group}>
                    <div className="px-4 py-2 bg-primary-light/40">
                      <p className="text-[11px] font-bold uppercase tracking-wide text-primary">{group}</p>
                    </div>
                    {Object.entries(fields as Record<string, string>).map(([key, val], i, arr) => (
                      <div
                        key={key}
                        className={`flex items-center px-4 py-2.5 ${i < arr.length - 1 ? 'border-b border-ink/5' : ''}`}
                      >
                        <span className="text-[12px] text-ink-soft w-1/2 shrink-0">{specLabel(key)}</span>
                        <span className="text-[12px] font-medium text-ink w-1/2 text-right">{val}</span>
                      </div>
                    ))}
                  </div>
                ))}
              </div>
            )}
          </div>
        )}

        {/* Compare — only for phones, not accessories */}
        {showCompare && (
          <Link to={`/krahaso/${product.id}`} className="card p-3 flex items-center justify-between">
            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-full bg-primary-light text-primary flex items-center justify-center">
                <GitCompare size={18} />
              </div>
              <div>
                <p className="font-semibold text-sm">Krahaso me produkte te tjera</p>
                <p className="text-[11px] text-ink-soft">Shiko anash perballe</p>
              </div>
            </div>
            <span className="text-primary font-semibold text-sm">{'>'}</span>
          </Link>
        )}

        {/* Accessories */}
        {product.accessories && product.accessories.length > 0 && (
          <div>
            <p className="font-display font-bold text-[15px] mb-2">Aksesore te rekomanduara</p>
            <div className="flex gap-3 overflow-x-auto no-scrollbar -mx-4 px-4">
              {product.accessories.map((a) => (
                <Link key={a.id} to={`/produkti/${a.id}`} className="block w-32 shrink-0">
                  <SmartImage
                    src={a.image_2d}
                    alt={a.name}
                    brand={a.brand}
                    className="aspect-square bg-primary-light/60 rounded-2xl"
                    imgClassName="w-full h-full object-contain p-2"
                  />
                  <p className="text-[11px] text-ink-soft mt-1 uppercase">{a.brand}</p>
                  <p className="text-[12px] font-semibold leading-tight line-clamp-2">{a.name}</p>
                  <p className="text-[12px] font-bold text-primary">{fmtPrice(a.pricing.final_price)}</p>
                </Link>
              ))}
            </div>
          </div>
        )}

        {/* CTA buttons */}
        <div className="flex gap-2 pt-2">
          <button onClick={handleAdd} className="btn-secondary flex-1 gap-2">
            <ShoppingBag size={16} />
            {added ? 'U shtua!' : 'Shto ne shporte'}
          </button>
          <button onClick={handleBuyNow} className="btn-primary flex-1 gap-2">
            <ShoppingCart size={16} />
            Bli tani
          </button>
        </div>
      </div>
    </div>
  );
}

