import type { Metadata } from 'next';
import Link from 'next/link';
import { Header } from '@/components/Header';
import { Footer } from '@/components/Footer';
import { ProductCard } from '@/components/ProductCard';
import { getProducts } from '@/lib/store';

export const revalidate = 60;
export const metadata: Metadata = { title: 'Tienda' };

export default async function Shop({ searchParams }: { searchParams: Promise<{ c?: string }> }) {
  const { c } = await searchParams;
  const all = await getProducts();
  const categories = [...new Set(all.map((p) => p.category))];
  const products = c ? all.filter((p) => p.category === c) : all;

  return (
    <>
      <Header />
      <main id="main" className="container page">
        <p className="eyebrow">Tienda</p>
        <h1 className="h2">{c || 'Todos los productos'}</h1>
        <nav className="chips" aria-label="Categorías">
          <Link className={`chip${!c ? ' is-active' : ''}`} href="/tienda">Todos</Link>
          {categories.map((cat) => (
            <Link key={cat} className={`chip${cat === c ? ' is-active' : ''}`} href={`/tienda?c=${encodeURIComponent(cat)}`}>
              {cat}
            </Link>
          ))}
        </nav>
        <ul className="grid">
          {products.map((p) => <ProductCard key={p.id} product={p} />)}
        </ul>
        {products.length === 0 ? <p className="muted">No hay productos en esta categoría.</p> : null}
      </main>
      <Footer />
    </>
  );
}
