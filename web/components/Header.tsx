import Link from 'next/link';
import { STORE_NAME } from '@/lib/site';

const CATEGORIES = ['Hogar', 'Tecnología', 'Bienestar', 'Cocina', 'Mascotas'];

export function Header() {
  return (
    <>
      <div className="announcement">Envío gratis a toda Colombia · Pagas cuando recibes · Garantía 30 días</div>
      <header className="header">
        <div className="container header__inner">
          <Link className="logo" href="/">
            <span className="logo__mark" aria-hidden="true" />
            {STORE_NAME}
          </Link>
          <nav className="nav" aria-label="Principal">
            <ul>
              {CATEGORIES.map((c) => (
                <li key={c}>
                  <Link href={`/tienda?c=${encodeURIComponent(c)}`}>{c}</Link>
                </li>
              ))}
            </ul>
          </nav>
          <Link className="btn btn--primary btn--sm" href="/tienda">
            Ver tienda
          </Link>
        </div>
      </header>
    </>
  );
}
