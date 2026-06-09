import { Link } from 'react-router-dom';
import { Star } from 'lucide-react';
import type { Product } from '../types';
import { fmtPercent, fmtPrice } from '../lib/format';
import SmartImage from './SmartImage';

export function ProductCardMini({ product }: { product: Product }) {
  return (
    <Link to={`/produkti/${product.id}`} className="block w-40 shrink-0">
      <SmartImage
        src={product.image_2d ?? null}
        alt={product.name}
        brand={product.brand}
        className="aspect-square rounded-2xl bg-primary-light/30"
        imgClassName="w-full h-full object-contain p-2"
      />
      <p className="text-[11px] text-ink-soft mt-2 uppercase tracking-wide">{product.brand}</p>
      <p className="text-[13px] font-semibold leading-tight line-clamp-2">{product.name}</p>
      <div className="flex items-center gap-2 mt-1">
        <p className="text-[13px] font-bold text-primary">{fmtPrice(product.pricing.final_price)}</p>
        {product.pricing.discount_percent > 0 && (
          <span className="text-[10px] text-ink-soft line-through">
            {fmtPrice(product.pricing.base_price)}
          </span>
        )}
      </div>
    </Link>
  );
}

export function ProductCardList({ product }: { product: Product }) {
  return (
    <Link to={`/produkti/${product.id}`} className="card flex gap-3 p-3 items-center">
      <SmartImage
        src={product.image_2d ?? null}
        alt={product.name}
        brand={product.brand}
        className="w-20 h-20 shrink-0 rounded-2xl bg-primary-light/30"
        imgClassName="w-full h-full object-contain p-2"
      />
      <div className="flex-1 min-w-0">
        <p className="text-[11px] text-ink-soft uppercase tracking-wide">{product.brand}</p>
        <p className="font-semibold text-[14px] leading-tight truncate">{product.name}</p>
        {product.rating ? (
          <div className="flex items-center gap-1 mt-0.5 text-[11px] text-ink-soft">
            <Star size={12} className="fill-amber-400 stroke-amber-400" />
            <span>{product.rating.toFixed(1)}</span>
            {product.review_count != null && <span>({product.review_count})</span>}
          </div>
        ) : null}
        <div className="flex items-center gap-2 mt-1">
          <span className="font-bold text-primary text-[14px]">{fmtPrice(product.pricing.final_price)}</span>
          {product.pricing.discount_percent > 0 && (
            <>
              <span className="text-[11px] text-ink-soft line-through">
                {fmtPrice(product.pricing.base_price)}
              </span>
              <span className="pill bg-primary-light text-primary">
                {fmtPercent(product.pricing.discount_percent)}
              </span>
            </>
          )}
        </div>
      </div>
    </Link>
  );
}
