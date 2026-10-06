export const STORE_NAME = process.env.NEXT_PUBLIC_STORE_NAME || 'Tienda Norte';
export const WHATSAPP = (process.env.NEXT_PUBLIC_WHATSAPP || '').replace(/\D/g, '');
export const DELIVERY_DAYS = '1–5 días hábiles';

const cop = new Intl.NumberFormat('es-CO', { maximumFractionDigits: 0 });
export const money = (n: number) => `$${cop.format(n)}`;

/** Enlace de WhatsApp; '' si no hay número configurado. */
export function whatsappUrl(message: string, number = WHATSAPP): string {
  const n = number.replace(/\D/g, '');
  return n ? `https://wa.me/${n}?text=${encodeURIComponent(message)}` : '';
}

export const BENEFITS: [string, string][] = [
  ['Pago contra entrega', 'Pagas en efectivo cuando el pedido llega a tu puerta.'],
  [`Envío en ${DELIVERY_DAYS}`, 'Despachamos desde bodegas en Colombia.'],
  ['Garantía de 30 días', 'Si algo falla, te lo cambiamos sin preguntas.'],
  ['Soporte por WhatsApp', 'Confirmamos tu pedido y respondemos en minutos.'],
];

export const FAQ: [string, string][] = [
  ['¿Cómo pago?', 'En efectivo, cuando la transportadora te entrega el pedido. No necesitas tarjeta.'],
  ['¿Cuánto tarda el envío?', `Entre ${DELIVERY_DAYS} según tu ciudad.`],
  ['¿Y si no me gusta o llega dañado?', 'Tienes 30 días de garantía. Escríbenos por WhatsApp y lo cambiamos.'],
  ['¿Envían a mi municipio?', 'Enviamos a casi todos los municipios de Colombia. Si tienes dudas, escríbenos antes de pedir.'],
];

export const DEPARTMENTS = [
  'Amazonas', 'Antioquia', 'Arauca', 'Atlántico', 'Bogotá D.C.', 'Bolívar', 'Boyacá', 'Caldas', 'Caquetá',
  'Casanare', 'Cauca', 'Cesar', 'Chocó', 'Córdoba', 'Cundinamarca', 'Guainía', 'Guaviare', 'Huila', 'La Guajira',
  'Magdalena', 'Meta', 'Nariño', 'Norte de Santander', 'Putumayo', 'Quindío', 'Risaralda',
  'San Andrés y Providencia', 'Santander', 'Sucre', 'Tolima', 'Valle del Cauca', 'Vaupés', 'Vichada',
];
