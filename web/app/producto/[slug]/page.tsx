import type { Metadata } from 'next';
import Link from 'next/link';
import { notFound } from 'next/navigation';
import { Benefits } from '@/components/Benefits';
import { BuyBar } from '@/components/BuyBar';
import { Footer } from '@/components/Footer';
import { OrderForm } from '@/components/OrderForm';
import { ProductImage } from '@/components/ProductImage';
import { getProduct, getProducts, price, discount } from '@/lib/store';
import { FAQ, STORE_NAME, money, whatsappUrl } from '@/lib/site';

export const revalidate = 60;

export async function generateStaticParams() {
  return (await getProducts()).map((p) => ({ slug: p.slug }));
}

export async function generateMetadata({ params }: { params: Promise<{ slug: string }> }): Promise<Metadata> {
  const product = await getProduct((await params).slug);
  return product ? { title: product.name, description: product.short } : {};
}

export default async function ProductPage({ params }: { params: Promise<{ slug: string }> }) {
  const product = await getProduct((await params).slug);
  if (!product) notFound();

  const unit = price(product);
  const off = discount(product);
  const inStock = product.stock > 0;
  const wa = whatsappUrl(`¡Hola! Tengo una pregunta sobre ${product.name}`);

  return (
    <>
      <div className="announcement">
        {off ? `Oferta: -${off} % · ` : ''}Envío gratis · Pagas al recibir
      </div>
      <header className="header">
        <div className="container header__inner">
          <Link className="logo" href="/">
            <span className="logo__mark" aria-hidden="true" />
            {STORE_NAME}
          </Link>
          {wa ? (
            <a className="link" href={wa} target="_blank" rel="noopener">¿Dudas? WhatsApp</a>
          ) : (
            <Link className="link" href="/tienda">Ver más productos</Link>
          )}
        </div>
      </header>

      <main id="main">
        <section className="container product">
          <div className="gallery">
            <div className="gallery__main">
              <ProductImage product={product} sizes="(max-width: 960px) 100vw, 600px" priority label="Foto principal del producto" />
            </div>
          </div>

          <div className="product__info">
            <p className="eyebrow">{product.eyebrow || product.category}</p>
            <h1 className="h1 h1--product">{product.name}</h1>
            <div className="price price--lg">
              <span className="price__now">{money(unit)}</span>
              {off ? (
                <>
                  <del className="price__old">{money(product.regular_price)}</del>
                  <span className="price__tag">-{off} %</span>
                </>
              ) : null}
            </div>
            <p className="lead lead--sm">{product.short}</p>
            {product.points.length ? (
              <ul className="points">
                {product.points.map((p) => <li key={p}>{p}</li>)}
              </ul>
            ) : null}

            {inStock ? (
              <OrderForm productId={product.id} unitPrice={unit} maxQty={Math.min(5, product.stock)} />
            ) : (
              <div className="cod">
                <p className="cod__title">Agotado por ahora</p>
                {wa ? <a className="btn btn--secondary" href={wa} target="_blank" rel="noopener">Avísame por WhatsApp</a> : null}
              </div>
            )}
          </div>
        </section>

        <Benefits />

        {product.sections.length || product.includes.length ? (
          <section className="section">
            <div className="container details">
              <p className="eyebrow">Detalles</p>
              <div className="prose">
                {product.sections.map((s) => (
                  <div key={s.title}>
                    <h2>{s.title}</h2>
                    <p>{s.text}</p>
                  </div>
                ))}
                {product.includes.length ? (
                  <div>
                    <h3>Qué incluye</h3>
                    <ul>{product.includes.map((i) => <li key={i}>{i}</li>)}</ul>
                  </div>
                ) : null}
              </div>
            </div>
          </section>
        ) : null}

        <section className="section section--paper">
          <div className="container faq">
            <div>
              <p className="eyebrow">Preguntas frecuentes</p>
              <h2 className="h2">Antes de pedir</h2>
            </div>
            <div>
              {FAQ.map(([q, a]) => (
                <details key={q} className="faq__item">
                  <summary>{q}</summary>
                  <p className="muted">{a}</p>
                </details>
              ))}
            </div>
          </div>
        </section>

        {inStock ? (
          <section className="cta">
            <div className="container cta__inner">
              <div>
                <p className="eyebrow eyebrow--light">{off ? 'Oferta por tiempo limitado' : 'Envío gratis a toda Colombia'}</p>
                <p className="h2 h2--light">{money(unit)} · Pagas al recibir</p>
              </div>
              <a className="btn btn--light" href="#pedido">Pedir ahora</a>
            </div>
          </section>
        ) : null}
      </main>

      <Footer cta={false} />
      {inStock ? <BuyBar total={unit} /> : null}

      <script
        type="application/ld+json"
        dangerouslySetInnerHTML={{
          __html: JSON.stringify({
            '@context': 'https://schema.org',
            '@type': 'Product',
            name: product.name,
            description: product.short,
            sku: product.sku,
            ...(product.image_url ? { image: product.image_url } : {}),
            offers: {
              '@type': 'Offer',
              priceCurrency: 'COP',
              price: unit,
              availability: inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            },
          }).replace(/</g, '\\u003c'),
        }}
      />
    </>
  );
}
