import { STORE_NAME, DELIVERY_DAYS, whatsappUrl } from '@/lib/site';

export function Footer({ cta = true }: { cta?: boolean }) {
  const wa = whatsappUrl('¡Hola! Quiero asesoría antes de comprar.');
  return (
    <>
      {cta && wa ? (
        <section className="cta">
          <div className="container cta__inner">
            <div>
              <p className="eyebrow eyebrow--light">¿Dudas antes de comprar?</p>
              <h2 className="h2 h2--light">Escríbenos y te asesoramos en minutos.</h2>
            </div>
            <a className="btn btn--light" href={wa} target="_blank" rel="noopener">
              Escribir por WhatsApp
            </a>
          </div>
        </section>
      ) : null}
      <footer className="footer">
        <div className="container footer__inner">
          <div>
            <p className="footer__name">{STORE_NAME}</p>
            <p className="muted footer__text">Productos útiles con pago contra entrega en toda Colombia.</p>
          </div>
          <div>
            <p className="eyebrow">Compra segura</p>
            <ul>
              <li>Pago contra entrega</li>
              <li>Envío en {DELIVERY_DAYS}</li>
              <li>Garantía de 30 días</li>
            </ul>
          </div>
        </div>
        <div className="container footer__legal">
          © {new Date().getFullYear()} {STORE_NAME}
        </div>
      </footer>
    </>
  );
}
