import Link from 'next/link';
import { type Product, price, discount } from '@/lib/store';
import { money } from '@/lib/site';
import { ProductImage } from './ProductImage';

export function ProductCard({ product }: { product: Product }) {
  const off = discount(product);
  return (
    <li className="card">
      <Link className="card__link" href={`/producto/${product.slug}`}>
        <div className="card__media">
          <ProductImage product={product} sizes="(max-width: 600px) 50vw, 300px" />
          {product.stock <= 0 ? (
            <span className="card__badge">Agotado</span>
          ) : off ? (
            <span className="card__badge card__badge--sale">-{off} %</span>
          ) : null}
        </div>
        <div className="card__body">
          <p className="eyebrow">{product.eyebrow || product.category}</p>
          <h3 className="card__title">{product.name}</h3>
          <div className="price">
            <span className="price__now">{money(price(product))}</span>
            {off ? <del className="price__old">{money(product.regular_price)}</del> : null}
          </div>
          <p className="card__cod">✓ Pago contra entrega</p>
        </div>
      </Link>
    </li>
  );
}
