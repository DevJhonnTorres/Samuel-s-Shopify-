import type { Metadata } from 'next';
import { db, ORDER_STATUSES, type Order } from '@/lib/store';
import { STORE_NAME, money, whatsappUrl } from '@/lib/site';
import { adminKey } from '@/lib/admin';
import { logout, setStatus } from './actions';
import { LoginForm } from './LoginForm';

export const dynamic = 'force-dynamic';
export const metadata: Metadata = { title: 'Pedidos', robots: { index: false, follow: false } };

type Margin = { name: string; price: number; cost: number | null; margin: number; margin_pct: number };

function confirmMessage(o: Order) {
  return (
    `Hola ${o.customer_name.split(' ')[0]}, te escribimos de ${STORE_NAME} para confirmar tu pedido #${o.id}:\n\n` +
    `${o.quantity} × ${o.product_name}\nTotal a pagar al recibir: ${money(o.total)}\n` +
    `Dirección: ${o.address}, ${o.city} (${o.department})\n\n` +
    '¿Confirmas que lo recibes en esa dirección? Responde SÍ y lo despachamos hoy.'
  );
}

export default async function Admin() {
  const key = await adminKey();
  if (!key) {
    return (
      <main className="container page admin">
        <LoginForm />
      </main>
    );
  }

  const [orders, margins] = await Promise.all([
    db().rpc('admin_orders', { p_key: key }),
    db().rpc('admin_margins', { p_key: key }),
  ]);
  if (orders.error) {
    return (
      <main className="container page admin">
        <LoginForm />
      </main>
    );
  }

  const list = (orders.data ?? []) as Order[];
  const pending = list.filter((o) => o.status === 'por_confirmar').length;
  const delivered = list.filter((o) => o.status === 'entregado');
  const sales = delivered.reduce((s, o) => s + o.total, 0);

  return (
    <main className="container page admin">
      <div className="section__head">
        <div>
          <p className="eyebrow">Panel</p>
          <h1 className="h2">Pedidos</h1>
        </div>
        <form action={logout}><button className="btn btn--secondary btn--sm">Salir</button></form>
      </div>

      <div className="kpis">
        <div><span className="eyebrow">Por confirmar</span><strong>{pending}</strong></div>
        <div><span className="eyebrow">Pedidos</span><strong>{list.length}</strong></div>
        <div><span className="eyebrow">Entregados</span><strong>{delivered.length}</strong></div>
        <div><span className="eyebrow">Ventas entregadas</span><strong>{money(sales)}</strong></div>
      </div>

      {list.length === 0 ? (
        <p className="muted">Todavía no hay pedidos.</p>
      ) : (
        <div className="table-wrap">
          <table className="table">
            <thead>
              <tr><th>#</th><th>Fecha</th><th>Cliente</th><th>Producto</th><th>Total</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody>
              {list.map((o) => {
                const wa = whatsappUrl(confirmMessage(o), o.phone);
                return (
                  <tr key={o.id} className={o.status === 'por_confirmar' ? 'is-new' : ''}>
                    <td>{o.id}</td>
                    <td>{new Date(o.created_at).toLocaleString('es-CO', { timeZone: 'America/Bogota', dateStyle: 'short', timeStyle: 'short' })}</td>
                    <td>
                      <strong>{o.customer_name}</strong>
                      <br /><span className="muted small">{o.phone} · {o.address}, {o.city} ({o.department})</span>
                    </td>
                    <td>{o.quantity} × {o.product_name}</td>
                    <td>{money(o.total)}</td>
                    <td>
                      <form action={setStatus} className="status-form">
                        <input type="hidden" name="id" value={o.id} />
                        <select name="status" defaultValue={o.status} aria-label={`Estado del pedido ${o.id}`}>
                          {Object.entries(ORDER_STATUSES).map(([v, l]) => <option key={v} value={v}>{l}</option>)}
                        </select>
                        <button className="btn btn--secondary btn--sm">Guardar</button>
                      </form>
                    </td>
                    <td>
                      <a className="btn btn--primary btn--sm" href={wa} target="_blank" rel="noopener">
                        {o.status === 'por_confirmar' ? 'Confirmar' : 'WhatsApp'}
                      </a>
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>
      )}

      <h2 className="h2 admin__sub">Margen real por producto</h2>
      <p className="muted small">
        Precio − costo proveedor − envío − $25.000 de anuncios − $10.000 de devoluciones esperadas (20 % de pedidos no
        recibidos).
      </p>
      <div className="table-wrap">
        <table className="table">
          <thead><tr><th>Producto</th><th>Precio</th><th>Costo</th><th>Margen</th><th>%</th></tr></thead>
          <tbody>
            {((margins.data ?? []) as Margin[]).map((m) => (
              <tr key={m.name}>
                <td>{m.name}</td>
                <td>{money(m.price)}</td>
                <td>{m.cost ? money(m.cost) : '—'}</td>
                <td className={m.margin <= 0 ? 'bad' : m.margin_pct < 15 ? 'warn' : 'ok'}>{money(m.margin)}</td>
                <td>{m.margin_pct} %</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </main>
  );
}
