import axios from 'axios';
import type { Category, DemoUser, Offer, Product } from '../types';
import { useUserStore } from '../stores/userStore';

const baseURL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';

export const api = axios.create({
  baseURL,
  timeout: 12000,
});

api.interceptors.request.use((config) => {
  const userId = useUserStore.getState().selectedUserId;
  if (userId) {
    config.params = { ...(config.params || {}), user_id: userId };
  }
  return config;
});

export async function fetchCategories(): Promise<Category[]> {
  const { data } = await api.get('/categories');
  return data.data ?? data;
}

export async function fetchProducts(params: Record<string, any> = {}): Promise<Product[]> {
  const { data } = await api.get('/products', { params });
  return data.data ?? data;
}

export async function fetchProduct(id: number | string): Promise<Product> {
  const { data } = await api.get(`/products/${id}`);
  return data.data ?? data;
}

export async function fetchFeatured(): Promise<Product[]> {
  const { data } = await api.get('/featured');
  return data.data ?? data;
}

export async function fetchTrending(): Promise<Product[]> {
  const { data } = await api.get('/products', { params: { trending: 1 } });
  return data.data ?? data;
}

export async function fetchOffers(): Promise<Offer[]> {
  const { data } = await api.get('/offers');
  return data.data ?? data;
}

export async function fetchDemoUsers(): Promise<DemoUser[]> {
  const { data } = await api.get('/users');
  return data.data ?? data;
}

export interface Banner {
  id: number;
  title: string;
  subtitle?: string | null;
  image?: string | null;
  link_url?: string | null;
  link_text?: string | null;
}

export async function fetchBanners(): Promise<Banner[]> {
  const { data } = await api.get('/banners');
  return data.data ?? data;
}
