import Link from 'next/link';
import { Header } from '@/components/Header';
import { Footer } from '@/components/Footer';

export default function NotFound() {
  return (
    <>
      <Header />
      <main id="main" className="container page">
        <p className="eyebrow">Error 404</p>
        <h1 className="h2">No encontramos esta página</h1>
        <div className="actions">
          <Link className="btn btn--primary" href="/tienda">Ver productos</Link>
        </div>
      </main>
      <Footer cta={false} />
    </>
  );
}
