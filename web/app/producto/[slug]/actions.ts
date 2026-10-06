'use server';

import { redirect } from 'next/navigation';
import { revalidatePath } from 'next/cache';
import { db } from '@/lib/store';
import { DEPARTMENTS } from '@/lib/site';

export type OrderState = { error?: string; values?: Record<string, string> };

const ERRORS: Record<string, string> = {
  phone: 'Escribe un celular colombiano válido (10 dígitos, empieza por 3).',
  name: 'Escribe tu nombre completo.',
  state: 'Selecciona tu departamento.',
  city: 'Escribe tu ciudad o municipio.',
  address: 'Escribe la dirección completa de entrega.',
  quantity: 'Elige una cantidad entre 1 y 5.',
  product: 'Este producto no está disponible en este momento.',
  stock: 'No tenemos unidades suficientes. Prueba con una cantidad menor.',
  rate: 'Ya recibimos varios pedidos con este celular. Escríbenos por WhatsApp y te ayudamos.',
};

export async function createOrder(_prev: OrderState, form: FormData): Promise<OrderState> {
  const values = Object.fromEntries(
    ['name', 'phone', 'department', 'city', 'address', 'quantity'].map((k) => [k, String(form.get(k) ?? '').trim()]),
  );

  // Honeypot: los bots llenan todos los campos.
  if (form.get('website')) return { error: ERRORS.product };

  if (!DEPARTMENTS.includes(values.department)) return { error: ERRORS.state, values };

  const { data, error } = await db().rpc('create_order', {
    p_product_id: String(form.get('product_id') ?? ''),
    p_quantity: Number(values.quantity) || 1,
    p_name: values.name,
    p_phone: values.phone,
    p_department: values.department,
    p_city: values.city,
    p_address: values.address,
  });

  if (error) {
    const code = Object.keys(ERRORS).find((k) => error.message === k);
    if (!code) console.error('create_order', error);
    return {
      error: code ? ERRORS[code] : 'No pudimos crear el pedido. Escríbenos por WhatsApp y lo hacemos contigo.',
      values,
    };
  }

  const row = Array.isArray(data) ? data[0] : data;
  revalidatePath('/', 'layout');
  redirect(`/gracias?pedido=${row.order_id}&total=${row.total}&n=${encodeURIComponent(values.name.split(' ')[0])}`);
}
