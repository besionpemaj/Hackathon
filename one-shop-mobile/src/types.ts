export interface Category {
  id: number;
  name: string;
  slug: string;
  icon?: string | null;
  items_count?: number;
}

export interface Pricing {
  base_price: number;
  final_price: number;
  discount_percent: number;
  plan_discount: number;
  loyalty_discount: number;
  offer_discount: number;
}

export interface Product {
  id: number;
  name: string;
  brand: string;
  description?: string | null;
  category?: string;
  category_slug?: string;
  image_2d?: string | null;
  has_3d?: boolean;
  model_3d_url?: string | null;
  rating?: number;
  review_count?: number;
  year?: number;
  os?: string | null;
  is_featured?: boolean;
  is_trending?: boolean;
  specs?: Record<string, Record<string, string>> | null;
  colors?: ProductColor[] | null;
  storage_options?: string[] | null;
  pricing: Pricing;
  postpaid_teaser?: Pricing | null;
  accessories?: Product[];
}

export interface ProductColor {
  name: string;
  hex: string;
}

export interface DemoUser {
  id: number;
  name: string;
  plan_type: 'prepaid' | 'postpaid';
  account_type?: 'personal' | 'business';
  loyalty_months: number;
}

export interface Offer {
  id: number;
  product: { id: number; name: string; brand: string; image_2d: string | null };
  custom_discount: number;
  is_hot: boolean;
  label?: string | null;
  target_plan_type?: 'prepaid' | 'postpaid' | null;
  min_loyalty_months?: number | null;
  end_date: string;
  pricing: Pricing;
}

export interface Filters {
  type: 'all' | 'phones' | 'accessories';
  os: string[];
  years: number[];
  brands: string[];
  maxPrice?: number;
}
