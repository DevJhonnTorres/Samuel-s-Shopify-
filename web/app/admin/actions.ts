'use server';

import { cookies } from 'next/headers';
import { redirect } from 'next/navigation';
import { revalidatePath } from 'next/cache';
import { db, ORDER_STATUSES } from '@/lib/store';
import { ADMIN_COOKIE as COOKIE, adminKey } from '@/lib/admin';

export async function login(_prev: { error?: string }, form: FormData): Promise<{ error?: string }> {
  const key = String(form.get('key') ?? '').trim();
  const { error } = await db().rpc('admin_orders', { p_key: key });
  if (error) return { error: 'Clave incorrecta.' };
  (await cookies()).set(COOKIE, key, {
    httpOnly: true,
    secure: process.env.NODE_ENV === 'production',
    sameSite: 'strict',
    path: '/admin',
    maxAge: 60 * 60 * 24 * 30,
  });
  redirect('/admin');
}

export async function logout() {
  (await cookies()).delete({ name: COOKIE, path: '/admin' });
  redirect('/admin');
}

export async function setStatus(form: FormData) {
  const status = String(form.get('status'));
  if (!(status in ORDER_STATUSES)) return;
  const { error } = await db().rpc('admin_set_status', {
    p_key: await adminKey(),
    p_id: Number(form.get('id')),
    p_status: status,
  });
  if (error) console.error('admin_set_status', error);
  revalidatePath('/admin');
  revalidatePath('/', 'layout');
}
