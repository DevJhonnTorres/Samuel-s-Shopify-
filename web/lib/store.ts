import 'server-only';
import { createClient } from '@supabase/supabase-js';

export type Product = {
  id: string;
  sku: string;
  slug: string;
  name: string;
  category: string;
  eyebrow: string | null;
  short: string;
  points: string[];
  sections: { title: string; text: string }[];
  includes: string[];
  regular_price: number;
  sale_price: number | null;
  stock: number;
  featured: boolean;
  image_url: string | null;
  sort: number;
};

export type Order = {
  id: number;
  created_at: string;
  status: OrderStatus;
  product_name: string;
  unit_price: number;
  quantity: number;
  total: number;
  customer_name: string;
  phone: string;
  department: string;
  city: string;
  address: string;
};

export const ORDER_STATUSES = {
  por_confirmar: 'Por confirmar',
  confirmado: 'Confirmado',
  despachado: 'Despachado',
  entregado: 'Entregado',
  devuelto: 'Devuelto',
  cancelado: 'Cancelado',
} as const;
export type OrderStatus = keyof typeof ORDER_STATUSES;

// Columnas públicas: el costo del proveedor nunca sale de la base de datos.
const PUBLIC_COLUMNS =
  'id, sku, slug, name, category, eyebrow, short, points, sections, includes, regular_price, sale_price, stock, featured, image_url, sort';

export function db() {
  const url = process.env.NEXT_PUBLIC_SUPABASE_URL;
  const key = process.env.NEXT_PUBLIC_SUPABASE_PUBLISHABLE_KEY;
  if (!url || !key) throw new Error('Faltan NEXT_PUBLIC_SUPABASE_URL / NEXT_PUBLIC_SUPABASE_PUBLISHABLE_KEY');
  return createClient(url, key, { auth: { persistSession: false } });
}

export async function getProducts(category?: string): Promise<Product[]> {
  let query = db().from('products').select(PUBLIC_COLUMNS).order('sort');
  if (category) query = query.eq('category', category);
  const { data, error } = await query;
  if (error) throw error;
  return (data ?? []) as Product[];
}

export async function getProduct(slug: string): Promise<Product | null> {
  const { data, error } = await db().from('products').select(PUBLIC_COLUMNS).eq('slug', slug).maybeSingle();
  if (error) throw error;
  return data as Product | null;
}

export function price(p: Product): number {
  return p.sale_price ?? p.regular_price;
}

export function discount(p: Product): number {
  if (!p.sale_price || p.sale_price >= p.regular_price) return 0;
  return Math.round((1 - p.sale_price / p.regular_price) * 100);
}
