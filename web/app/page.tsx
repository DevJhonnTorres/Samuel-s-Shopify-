import Link from 'next/link';
import { Header } from '@/components/Header';
import { Footer } from '@/components/Footer';
import { Benefits } from '@/components/Benefits';
import { ProductCard } from '@/components/ProductCard';
import { ProductImage } from '@/components/ProductImage';
import { getProducts, price } from '@/lib/store';
import { money } from '@/lib/site';

export const revalidate = 60;

export default async function Home() {
  const products = await getProducts();
  const featured = products.filter((p) => p.featured).slice(0, 4);
  const hero = featured[0] ?? products[0];

  return (
    <>
      <Header />
      <main id="main">
        <section className="hero">
          <div className="container hero__inner">
            <div>
              <p className="eyebrow">Hecho para Colombia</p>
              <h1 className="h1">Lo que necesitas, en tu puerta. Pagas cuando llega.</h1>
              <p className="lead">
                Productos seleccionados para tu casa y tu día a día, con envío desde bodegas en Colombia. Sin tarjeta,
                sin riesgo: pagas en efectivo al recibir.
              </p>
              <div className="actions">
                <Link className="btn btn--primary" href="/tienda">Ver productos</Link>
                <a className="btn btn--secondary" href="#como-funciona">¿Cómo funciona?</a>
              </div>
              <ul className="hero__meta">
                <li>Pago contra entrega</li>
                <li>Envío desde Colombia</li>
                <li>Soporte por WhatsApp</li>
              </ul>
            </div>
            {hero ? (
              <div className="hero__visual">
                <div className="hero__img">
                  <ProductImage product={hero} sizes="(max-width: 960px) 100vw, 520px" priority label="Foto producto destacado" />
                </div>
                <div className="order-card" aria-hidden="true">
                  <p className="eyebrow">Ejemplo de pedido · Cali</p>
                  <p className="order-card__title">{hero.name}</p>
                  <p className="order-card__status"><span className="dot" />En camino · llega mañana</p>
                  <p className="muted small">Pagas {money(price(hero))} al recibir</p>
                </div>
              </div>
            ) : null}
          </div>
        </section>

        <Benefits />

        <section className="section">
          <div className="container">
            <div className="section__head">
              <div>
                <p className="eyebrow">Lo más vendido</p>
                <h2 className="h2">Los favoritos de la tienda</h2>
              </div>
              <Link className="link" href="/tienda">Ver todo →</Link>
            </div>
            <ul className="grid">
              {featured.map((p) => <ProductCard key={p.id} product={p} />)}
            </ul>
          </div>
        </section>

        <section id="como-funciona" className="section section--paper">
          <div className="container how">
            <div>
              <p className="eyebrow">Cómo funciona</p>
              <h2 className="h2">Pides hoy. Te llamamos. Pagas al recibir.</h2>
              <ol className="steps">
                <li><span className="steps__num">1</span><div><p className="steps__title">Haz tu pedido</p><p className="muted">Elige el producto y deja tu dirección. No pedimos tarjeta.</p></div></li>
                <li><span className="steps__num">2</span><div><p className="steps__title">Confirmamos por WhatsApp</p><p className="muted">Te escribimos para confirmar datos y hora de entrega.</p></div></li>
                <li><span className="steps__num">3</span><div><p className="steps__title">Recibe y paga</p><p className="muted">La transportadora te entrega y pagas en efectivo.</p></div></li>
              </ol>
            </div>
            <div className="terminal" aria-hidden="true">
              <p className="terminal__dim"># Así se ve el seguimiento de tu pedido</p>
              <p className="terminal__ok">✓ 09:12  Pedido recibido</p>
              <p className="terminal__ok">✓ 09:40  Confirmado por WhatsApp</p>
              <p className="terminal__ok">✓ 14:05  Despachado desde bodega Bogotá</p>
              <p className="terminal__hi">→ Mañana  En reparto · Cali</p>
              <p>&nbsp; Total a pagar al recibir: {hero ? money(price(hero)) : ''} COP</p>
            </div>
          </div>
        </section>
      </main>
      <Footer />
    </>
  );
}
