import { useEffect, useMemo, useRef, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { ArrowRight, Flame, Search, Sparkles, Star } from 'lucide-react';
import type { Category, DemoUser, Offer, Product } from '../types';
import { fetchCategories, fetchDemoUsers, fetchOffers, fetchTrending } from '../lib/api';
import { ProductCardMini } from '../components/ProductCard';
import SmartImage from '../components/SmartImage';
import { useUserStore } from '../stores/userStore';
import { fmtPercent, fmtPrice } from '../lib/format';

/* ------------------------------------------------------------------ */
/* Hardcoded hero banners                                               */
/* ------------------------------------------------------------------ */
const BANNERS = [
  {
    id: 1,
    label: 'Plan Postpaid',
    title: 'Beso ne ONE',
    subtitle: 'Kliento postpaid fitojne zbritje ekstra deri ne 25% per cdo pajisje te re.',
    cta: 'Shiko ofertat',
    ctaPath: '/katalog',
    bg: 'from-primary to-[#3b0d8a]',
    accent: '#c084fc',
  },
  {
    id: 2,
    label: 'Oferta Ekskluzive',
    title: 'Galaxy S24 Ultra',
    subtitle: 'Kamera 200 MP · Zbritje deri 30%',
    cta: 'Bli tani',
    ctaPath: '/katalog',
    bg: 'from-[#1428A0] to-[#0d1f7c]',
    accent: '#4f8fff',
  },
  {
    id: 3,
    label: 'Aksesore',
    title: 'Perfundo setin',
    subtitle: 'Earbuds, case dhe karikues — gjithcka per pajisjen tende ne nje vend.',
    cta: 'Shfleto',
    ctaPath: '/katalog?type=accessories',
    bg: 'from-[#0f766e] to-[#134e4a]',
    accent: '#5eead4',
  },
];

export default function HomePage() {
  const nav = useNavigate();
  const userId = useUserStore((s) => s.selectedUserId);
  const [trending, setTrending] = useState<Product[]>([]);
  const [offers, setOffers] = useState<Offer[]>([]);
  const [categories, setCategories] = useState<Category[]>([]);
  const [users, setUsers] = useState<DemoUser[]>([]);
  const [bannerIdx, setBannerIdx] = useState(0);
  const [loading, setLoading] = useState(true);
  const bannerTimer = useRef<ReturnType<typeof setInterval> | null>(null);

  useEffect(() => {
    let alive = true;
    setLoading(true);
    setBannerIdx(0);
    const startedAt = performance.now();
    const MIN_LOAD_MS = 450;

    (async () => {
      try {
        const [t, o, c, u] = await Promise.all([
          fetchTrending(),
          fetchOffers(),
          fetchCategories(),
          fetchDemoUsers(),
        ]);
        if (!alive) return;
        setTrending(t);
        setOffers(o);
        setCategories(c);
        setUsers(u);
      } catch (e) {
        console.error(e);
      } finally {
        if (!alive) return;
        const elapsed = performance.now() - startedAt;
        const wait = Math.max(0, MIN_LOAD_MS - elapsed);
        setTimeout(() => alive && setLoading(false), wait);
      }
    })();

    return () => { alive = false; };
  }, [userId]);

  /* Auto-advance banners — always start on the first slide, wait 5s before rotating */
  useEffect(() => {
    if (loading) return;

    setBannerIdx(0);
    if (bannerTimer.current) clearInterval(bannerTimer.current);

    const delay = setTimeout(() => {
      bannerTimer.current = setInterval(
        () => setBannerIdx((i) => (i + 1) % BANNERS.length),
        4000,
      );
    }, 5000);

    return () => {
      clearTimeout(delay);
      if (bannerTimer.current) clearInterval(bannerTimer.current);
    };
  }, [loading]);

  const currentUser = users.find((u) => u.id === userId) ?? null;

  /* Personal offers = targeted to this user's segment or loyalty.
     If no user is selected, this list is empty. */
  const personalOffers = useMemo(() => {
    if (!currentUser) return [];
    return offers.filter(
      (o) =>
        (o.target_plan_type && o.target_plan_type === currentUser.plan_type) ||
        (o.min_loyalty_months !== null &&
          o.min_loyalty_months !== undefined &&
          o.min_loyalty_months > 0 &&
          currentUser.loyalty_months >= o.min_loyalty_months),
    );
  }, [offers, currentUser]);

  /* Public hot offers = is_hot true, product not already shown in personal section */
  const hotOffers = useMemo(() => {
    const personalProductIds = new Set(personalOffers.map((o) => o.product.id));
    return offers.filter(
      (o) =>
        o.is_hot &&
        !o.target_plan_type &&
        (!o.min_loyalty_months || o.min_loyalty_months === 0) &&
        !personalProductIds.has(o.product.id),
    );
  }, [offers, personalOffers]);

  const banner = BANNERS[bannerIdx];

  if (loading) {
    return (
      <div className="flex flex-col items-center justify-center min-h-[70vh] gap-4 px-4 bg-primary-light/20">
        <div className="w-11 h-11 rounded-full border-[3px] border-primary/15 border-t-primary animate-spin" />
        <p className="text-[13px] text-ink-soft font-medium">Duke ngarkuar Kreun...</p>
      </div>
    );
  }

  return (
    <div className="px-4 py-4 space-y-6">
      <Link to="/katalog" className="flex items-center gap-2 input">
        <Search size={18} className="text-ink-soft" />
        <span className="text-ink-soft">Kerko produkte...</span>
      </Link>

      {/* Hero banner carousel */}
      <section>
        <div
          className={`relative rounded-3xl overflow-hidden bg-gradient-to-br ${banner.bg} text-white shadow-soft min-h-[168px]`}
        >
          {/* decorative circles */}
          <div
            className="absolute -right-8 -top-8 w-40 h-40 rounded-full opacity-20"
            style={{ background: banner.accent }}
          />
          <div
            className="absolute -right-2 bottom-0 w-24 h-24 rounded-full opacity-10"
            style={{ background: banner.accent }}
          />

          <div className="relative p-5 max-w-[72%]">
            <span
              className="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider mb-3"
              style={{ background: banner.accent + '33', color: banner.accent }}
            >
              {banner.label}
            </span>
            <h2 className="font-display font-extrabold text-2xl leading-tight mb-1">{banner.title}</h2>
            <p className="text-white/75 text-[12px] leading-snug mb-4">{banner.subtitle}</p>
            <button
              onClick={() => nav(banner.ctaPath)}
              className="inline-flex items-center gap-1.5 bg-white/15 hover:bg-white/25 text-white text-[12px] font-semibold rounded-full px-4 py-2 transition"
            >
              {banner.cta} <ArrowRight size={13} />
            </button>
          </div>

          {/* dot indicators */}
          <div className="absolute bottom-3 right-4 flex gap-1.5">
            {BANNERS.map((_, i) => (
              <button
                key={i}
                onClick={() => setBannerIdx(i)}
                className={`h-1.5 rounded-full transition-all ${
                  i === bannerIdx ? 'w-5 bg-white' : 'w-1.5 bg-white/40'
                }`}
              />
            ))}
          </div>
        </div>
      </section>

      {trending.length > 0 && (
        <section>
          <SectionHeader title="Trending tani" onAll={() => nav('/katalog')} />
          <div className="flex gap-3 overflow-x-auto no-scrollbar -mx-4 px-4">
            {trending.map((p) => (
              <ProductCardMini key={p.id} product={p} />
            ))}
          </div>
        </section>
      )}

      {personalOffers.length > 0 && (
        <section>
          <SectionHeader
            title="Vetem per ty"
            icon={<Sparkles size={16} className="text-amber-400" />}
          />
          <div className="flex gap-3 overflow-x-auto no-scrollbar -mx-4 px-4">
            {personalOffers.map((o) => (
              <Link
                key={o.id}
                to={`/produkti/${o.product.id}`}
                /* White card matching the reference: amber discount pill top-left,
                   amber sparkle badge top-right, big bold price with struck-through
                   original, brand in amber uppercase, star rating with review count. */
                className="personal-offer-card relative block w-52 shrink-0 rounded-2xl bg-white p-3"
              >
                {/* Top-left discount pill */}
                <span
                  className="absolute top-2.5 left-2.5 z-10 pill text-[10px] font-extrabold"
                  style={{ background: '#F5B400', color: '#3a2400' }}
                >
                  {fmtPercent(o.pricing.discount_percent)}
                </span>

                {/* Top-right sparkle badge */}
                <span
                  className="absolute top-2.5 right-2.5 z-10 w-7 h-7 rounded-full flex items-center justify-center"
                  style={{ background: 'rgba(245, 180, 0, 0.18)' }}
                >
                  <Sparkles size={14} className="text-amber-500" strokeWidth={2.5} />
                </span>

                <div className="aspect-square bg-ink/[0.03] rounded-xl overflow-hidden">
                  {o.product.image_2d ? (
                    <img
                      src={o.product.image_2d}
                      alt={o.product.name}
                      loading="lazy"
                      decoding="async"
                      className="w-full h-full object-contain p-1"
                    />
                  ) : (
                    <div className="w-full h-full flex items-center justify-center text-3xl font-extrabold text-primary/30">
                      {o.product.brand.charAt(0).toUpperCase()}
                    </div>
                  )}
                </div>

                {/* Price block */}
                <div className="mt-3 flex items-baseline gap-2">
                  <span className="font-display font-extrabold text-[20px] text-ink leading-none">
                    {fmtPrice(o.pricing.final_price)}
                  </span>
                  {o.pricing.discount_percent > 0 && (
                    <span className="text-[11px] text-ink-soft line-through">
                      {fmtPrice(o.pricing.base_price)}
                    </span>
                  )}
                </div>

                {/* Brand in amber, name in dark */}
                <p className="text-[10px] font-extrabold uppercase tracking-[0.15em] mt-2" style={{ color: '#D97706' }}>
                  {o.product.brand}
                </p>
                <p className="text-[13px] font-semibold leading-tight line-clamp-1 text-ink">
                  {o.product.name}
                </p>

                {/* Stars + review count (rating from product is not on Offer; show 4 default with offer label as count) */}
                <div className="flex items-center gap-1 mt-1.5">
                  {[0, 1, 2, 3, 4].map((i) => (
                    <Star
                      key={i}
                      size={10}
                      strokeWidth={2}
                      className={i < 4 ? 'fill-amber-400 stroke-amber-400' : 'fill-none stroke-ink-soft'}
                    />
                  ))}
                  {o.label && (
                    <span className="text-[10px] text-ink-soft ml-1">({o.label})</span>
                  )}
                </div>
              </Link>
            ))}
          </div>
        </section>
      )}

      {hotOffers.length > 0 && (
        <section>
          <SectionHeader
            title="Oferta per ty"
            icon={<Flame size={16} className="text-orange-500" />}
            onAll={() => nav('/katalog')}
          />
          <div className="flex gap-3 overflow-x-auto no-scrollbar -mx-4 px-4">
            {hotOffers.map((o) => (
              <Link key={o.id} to={`/produkti/${o.product.id}`} className="block w-44 shrink-0 card p-3">
                <SmartImage
                  src={o.product.image_2d}
                  alt={o.product.name}
                  brand={o.product.brand}
                  className="aspect-square bg-primary-light/60 rounded-xl"
                  imgClassName="w-full h-full object-contain p-1"
                />
                <div className="flex items-center justify-between mt-2">
                  <span className="pill bg-primary-light text-primary">{fmtPercent(o.pricing.discount_percent)}</span>
                  <span className="pill bg-orange-100 text-orange-600">HOT</span>
                </div>
                <p className="text-[11px] text-ink-soft mt-2 uppercase">{o.product.brand}</p>
                <p className="text-[13px] font-semibold leading-tight line-clamp-2">{o.product.name}</p>
                <p className="text-[13px] font-bold text-primary mt-1">{fmtPrice(o.pricing.final_price)}</p>
              </Link>
            ))}
          </div>
        </section>
      )}

      {categories.length > 0 && (
        <section>
          <SectionHeader title="Shfleto sipas kategorise" onAll={() => nav('/katalog')} />
          <div className="grid grid-cols-2 gap-3">
            {categories.map((c) => (
              <button
                key={c.id}
                onClick={() =>
                  nav(
                    `/katalog?type=${
                      c.slug === 'accessories' ? 'accessories' : c.slug === 'phones' ? 'phones' : 'all'
                    }`,
                  )
                }
                className="card p-4 text-left"
              >
                <p className="text-[11px] text-ink-soft">{c.items_count ?? 0} produkte</p>
                <p className="font-display font-bold mt-1">{c.name}</p>
              </button>
            ))}
          </div>
        </section>
      )}
    </div>
  );
}

function SectionHeader({
  title,
  onAll,
  icon,
}: {
  title: string;
  onAll?: () => void;
  icon?: React.ReactNode;
}) {
  return (
    <div className="flex items-center justify-between mb-3">
      <div className="flex items-center gap-2">
        {icon}
        <h3 className="font-display font-bold text-[15px]">{title}</h3>
      </div>
      {onAll && (
        <button onClick={onAll} className="text-primary text-[12px] font-semibold">
          Shiko te gjitha
        </button>
      )}
    </div>
  );
}
