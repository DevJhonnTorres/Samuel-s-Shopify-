'use client';

import { useActionState, useState } from 'react';
import { createOrder, type OrderState } from '@/app/producto/[slug]/actions';
import { DEPARTMENTS, DELIVERY_DAYS, money } from '@/lib/site';

export function OrderForm({ productId, unitPrice, maxQty }: { productId: string; unitPrice: number; maxQty: number }) {
  const [state, action, pending] = useActionState<OrderState, FormData>(createOrder, {});
  const [qty, setQty] = useState(Number(state.values?.quantity) || 1);
  const v = state.values ?? {};

  return (
    <form id="pedido" className="cod" action={action}>
      <div className="cod__head">
        <p className="cod__title">Pide ahora, paga al recibir</p>
        <span className="cod__badge">Sin tarjeta</span>
      </div>

      {state.error ? (
        <p className="cod__error" role="alert">
          {state.error}
        </p>
      ) : null}

      <input type="hidden" name="product_id" value={productId} />
      <p className="hp" aria-hidden="true">
        <label>
          No llenar <input type="text" name="website" tabIndex={-1} autoComplete="off" />
        </label>
      </p>

      <div className="cod__row">
        <div className="field">
          <label htmlFor="f_name">Nombre completo</label>
          <input id="f_name" name="name" autoComplete="name" placeholder="Ej. María Gómez" required minLength={3} defaultValue={v.name} />
        </div>
        <div className="field">
          <label htmlFor="f_phone">Celular (WhatsApp)</label>
          <input
            id="f_phone" name="phone" type="tel" inputMode="numeric" autoComplete="tel-national"
            placeholder="300 000 0000" required pattern="^\+?(57)?\s?3[0-9\s]{9,12}$"
            title="Celular de 10 dígitos que empiece por 3" defaultValue={v.phone}
          />
        </div>
      </div>
      <div className="cod__row">
        <div className="field">
          <label htmlFor="f_dep">Departamento</label>
          <select id="f_dep" name="department" autoComplete="address-level1" required defaultValue={v.department ?? ''}>
            <option value="">Selecciona…</option>
            {DEPARTMENTS.map((d) => (
              <option key={d} value={d}>{d}</option>
            ))}
          </select>
        </div>
        <div className="field">
          <label htmlFor="f_city">Ciudad o municipio</label>
          <input id="f_city" name="city" autoComplete="address-level2" placeholder="Cali" required defaultValue={v.city} />
        </div>
      </div>
      <div className="field">
        <label htmlFor="f_addr">Dirección de entrega</label>
        <input
          id="f_addr" name="address" autoComplete="street-address" placeholder="Calle 00 # 00-00, barrio, apto"
          required minLength={6} defaultValue={v.address}
        />
      </div>
      <div className="cod__row cod__row--qty">
        <div className="field field--qty">
          <label htmlFor="f_qty">Cantidad</label>
          <select id="f_qty" name="quantity" value={qty} onChange={(e) => setQty(Number(e.target.value))}>
            {Array.from({ length: maxQty }, (_, i) => i + 1).map((n) => (
              <option key={n} value={n}>{n}</option>
            ))}
          </select>
        </div>
        <p className="cod__total">
          Envío: <strong>Gratis</strong>
          <br />
          Total: <strong>{money(unitPrice * qty)}</strong>
        </p>
      </div>

      <button type="submit" className="btn btn--primary btn--block" disabled={pending}>
        {pending ? 'Enviando pedido…' : 'Pedir y pagar al recibir'}
      </button>
      <p className="cod__note">Te confirmamos por WhatsApp antes de despachar. Llega en {DELIVERY_DAYS}.</p>
    </form>
  );
}
