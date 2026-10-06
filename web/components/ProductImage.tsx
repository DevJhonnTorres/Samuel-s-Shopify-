import Image from 'next/image';
import type { Product } from '@/lib/store';

export function ProductImage({ product, sizes, priority, label = 'Foto producto' }: {
  product: Product;
  sizes: string;
  priority?: boolean;
  label?: string;
}) {
  if (!product.image_url) return <span className="placeholder">{label}</span>;
  return (
    <Image className="product-img" src={product.image_url} alt={product.name} fill sizes={sizes} priority={priority} />
  );
}
