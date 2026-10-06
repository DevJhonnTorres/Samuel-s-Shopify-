import type { Metadata, Viewport } from 'next';
import { IBM_Plex_Mono, IBM_Plex_Sans, Source_Serif_4 } from 'next/font/google';
import { STORE_NAME } from '@/lib/site';
import './globals.css';

const serif = Source_Serif_4({ subsets: ['latin'], weight: ['600'], variable: '--font-serif' });
const sans = IBM_Plex_Sans({ subsets: ['latin'], weight: ['400', '500', '600'], variable: '--font-sans' });
const mono = IBM_Plex_Mono({ subsets: ['latin'], weight: ['400', '500'], variable: '--font-mono' });

export const metadata: Metadata = {
  title: { default: `${STORE_NAME} · Pagas cuando llega`, template: `%s · ${STORE_NAME}` },
  description: 'Productos útiles para tu casa con pago contra entrega y envío a toda Colombia.',
};

export const viewport: Viewport = { themeColor: '#fbfaf7' };

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="es-CO" className={`${serif.variable} ${sans.variable} ${mono.variable}`}>
      <body>{children}</body>
    </html>
  );
}
