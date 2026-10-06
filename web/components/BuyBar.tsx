'use client';

import { useEffect, useState } from 'react';
import { money } from '@/lib/site';

/** Barra fija en móvil: visible mientras el formulario de pedido no está en pantalla. */
export function BuyBar({ total }: { total: number }) {
  const [visible, setVisible] = useState(false);

  useEffect(() => {
    const target = document.getElementById('pedido');
    if (!target) return;
    const io = new IntersectionObserver(([entry]) => setVisible(!entry.isIntersecting));
    io.observe(target);
    return () => io.disconnect();
  }, []);

  return (
    <div className={`buybar${visible ? ' is-visible' : ''}`}>
      <div className="buybar__price">
        <strong>{money(total)}</strong>
        <span className="buybar__note">Pagas al recibir</span>
      </div>
      <a className="btn btn--primary" href="#pedido">
        Pedir ahora
      </a>
    </div>
  );
}
