import { useState } from 'react';

/**
 * Brand → gradient pair so the placeholder still looks branded
 * even when the image is missing or fails to load.
 */
const BRAND_COLORS: Record<string, [string, string]> = {
  samsung: ['#1428A0', '#003580'],
  apple:   ['#555', '#222'],
  google:  ['#4285F4', '#0F9D58'],
  xiaomi:  ['#FF6900', '#cc4400'],
  sony:    ['#000050', '#003087'],
  huawei:  ['#CF0A2C', '#8B0000'],
  anker:   ['#0088cc', '#004f7c'],
  belkin:  ['#0047ab', '#002366'],
  nomad:   ['#3a3a3a', '#1a1a1a'],
  jbl:     ['#FF6B00', '#D04000'],
  oneplus: ['#EB0029', '#8B0015'],
};

function brandGradient(brand?: string): string {
  if (!brand) return 'linear-gradient(135deg, #6B21D9, #3b0d8a)';
  const key = brand.toLowerCase();
  const match = Object.entries(BRAND_COLORS).find(([k]) => key.includes(k));
  const [a, b] = match ? match[1] : ['#6B21D9', '#3b0d8a'];
  return `linear-gradient(135deg, ${a}, ${b})`;
}

interface SmartImageProps {
  src?: string | null;
  alt: string;
  brand?: string;
  className?: string;
  /** classes applied to the <img> element only (sizing, object-fit, blend modes…) */
  imgClassName?: string;
  /** show a brand-coloured fallback (initial + name) when src is missing or errored */
  showBrandFallback?: boolean;
}

/**
 * Image with an animated skeleton shimmer while loading and a graceful
 * brand-coloured fallback when the source is missing or fails.
 *
 * Use it anywhere an <img> would go for product photos.
 */
export default function SmartImage({
  src,
  alt,
  brand,
  className = '',
  imgClassName = 'w-full h-full object-contain',
  showBrandFallback = true,
}: SmartImageProps) {
  const [loaded, setLoaded] = useState(false);
  const [errored, setErrored] = useState(false);

  const showFallback = !src || errored;

  return (
    <div className={`relative overflow-hidden ${className}`}>
      {/* Skeleton shimmer — visible until the image fires `load` */}
      {!loaded && !showFallback && (
        <div
          className="absolute inset-0 animate-shimmer"
          style={{
            background:
              'linear-gradient(90deg, rgba(0,0,0,0.04) 0%, rgba(0,0,0,0.12) 50%, rgba(0,0,0,0.04) 100%)',
            backgroundSize: '200% 100%',
          }}
        />
      )}

      {showFallback ? (
        showBrandFallback ? (
          <div
            className="w-full h-full flex flex-col items-center justify-center gap-1"
            style={{ background: brandGradient(brand) }}
          >
            <span className="text-white font-display font-extrabold text-2xl opacity-90 leading-none">
              {(brand?.charAt(0) ?? '?').toUpperCase()}
            </span>
            {brand && (
              <span className="text-white/60 text-[9px] font-medium uppercase tracking-widest">
                {brand.length > 8 ? brand.slice(0, 7) + '.' : brand}
              </span>
            )}
          </div>
        ) : null
      ) : (
        <img
          src={src!}
          alt={alt}
          loading="lazy"
          decoding="async"
          onLoad={() => setLoaded(true)}
          onError={() => setErrored(true)}
          className={`${imgClassName} transition-opacity duration-300 ${loaded ? 'opacity-100' : 'opacity-0'}`}
        />
      )}
    </div>
  );
}
