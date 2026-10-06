import { BENEFITS } from '@/lib/site';

export function Benefits({ limit = 4 }: { limit?: number }) {
  return (
    <section className="benefits" aria-label="Por qué comprar aquí">
      <div className="container benefits__grid">
        {BENEFITS.slice(0, limit).map(([title, text], i) => (
          <div key={title}>
            <span className="benefit__num">{String(i + 1).padStart(2, '0')}</span>
            <p className="benefit__title">{title}</p>
            <p className="benefit__text">{text}</p>
          </div>
        ))}
      </div>
    </section>
  );
}
