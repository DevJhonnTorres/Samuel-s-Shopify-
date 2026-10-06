import type { Metadata } from 'next';
import Link from 'next/link';
import { Header } from '@/components/Header';
import { Footer } from '@/components/Footer';
import { DELIVERY_DAYS, money, whatsappUrl } from '@/lib/site';

export const metadata: Metadata = { title: 'Pedido recibido', robots: { index: false } };

export default async function Thanks({
  searchParams,
}: {
  searchParams: Promise<{ pedido?: string; total?: string; n?: string }>;
}) {
  const { pedido, total, n } = await searchParams;
  const id = (pedido ?? '').replace(/\D/g, '');
  const amount = Number(total) || 0;
  const wa = id ? whatsappUrl(`Hola, hice el pedido #${id} y quiero confirmarlo.`) : '';

  return (
    <>
      <Header />
      <main id="main" className="container page">
        <section className="thanks">
          <p className="eyebrow">{id ? `Pedido #${id}` : 'Pedido'}</p>
          <h1 className="thanks__title">
            ¡Listo{n ? `, ${n.slice(0, 30)}` : ''}! Te escribiremos por WhatsApp para confirmar.
          </h1>
          {amount ? <p>Pagas {money(amount)} en efectivo cuando recibas el pedido.</p> : null}
          <p className="muted">Llega en {DELIVERY_DAYS} después de confirmar.</p>
          <div className="actions">
            {wa ? (
              <a className="btn btn--primary" href={wa} target="_blank" rel="noopener">Confirmar ya por WhatsApp</a>
            ) : null}
            <Link className="btn btn--secondary" href="/tienda">Seguir comprando</Link>
          </div>
        </section>
      </main>
      <Footer cta={false} />
    </>
  );
}
