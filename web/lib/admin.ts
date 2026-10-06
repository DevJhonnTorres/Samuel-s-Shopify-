import 'server-only';
import { cookies } from 'next/headers';

export const ADMIN_COOKIE = 'tn_admin';

export async function adminKey(): Promise<string> {
  return (await cookies()).get(ADMIN_COOKIE)?.value ?? '';
}
