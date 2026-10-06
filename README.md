# Tienda Norte – WordPress + WooCommerce

Tienda de dropshipping para Colombia: **WooCommerce + pago contra entrega + Wompi**.

- Diseño: Figma [Tienda Dropshipping – Mockups WordPress](https://www.figma.com/design/HOTmLKbm6jyAfTxTGGoyj9)
- Estrategia: [Estrategia de Dropshipping con WordPress en Colombia](https://claude.ai/code/artifact/59af9707-8150-4820-b24d-56503951ad62)

## Qué hay en el repo

```
docker-compose.yml                    WordPress + MariaDB + WP-CLI
bin/setup.sh                          instala y configura todo (COP, Colombia, plugins, URLs en español)
bin/demo-products.php                 4 productos de ejemplo (--demo)
wp-content/themes/tienda-norte/       tema propio (sin tema padre)
wp-content/plugins/tienda-norte-core/ lógica del negocio
```

### Tema `tienda-norte`
- Mismo sistema de diseño que el Figma: papel `#fbfaf7`, azul `#1f3b63`, Source Serif 4 / IBM Plex Sans / IBM Plex Mono.
- **Portada**: hero, beneficios, productos destacados y cómo funciona. Los textos del hero se editan en *Apariencia → Personalizar → Portada*.
- **Landing de producto** (`woocommerce/content-single-product.php`): galería, precio con % de descuento, puntos clave, **formulario de contra entrega en la misma página**, detalles, reseñas, preguntas frecuentes y **barra de compra fija en móvil**.
- Sin jQuery propio ni constructores visuales: un CSS y un JS pequeños.

### Plugin `tienda-norte-core`
| Función | Dónde |
| --- | --- |
| Pedido contra entrega sin carrito: crea el pedido de WooCommerce, descuenta stock y avisa por correo | `includes/class-cod-order.php` |
| Estado de pedido **Por confirmar** | `includes/class-order-status.php` |
| Botón **Confirmar por WhatsApp** con el mensaje listo (lista y detalle de pedidos) | `includes/class-whatsapp.php` |
| Campos del producto: costo proveedor, envío, CPA, SKU de Dropi, puntos clave | `includes/class-product-fields.php` |
| **Margen real** por producto (columna en el admin + `wp tienda-norte margen`) | `includes/class-margin.php`, `includes/class-cli.php` |
| Checkout clásico ajustado a Colombia (departamento, celular obligatorio, sin código postal) | `includes/class-checkout-co.php` |
| Ajustes: WhatsApp, % devoluciones, costos por defecto | *WooCommerce → Tienda Norte* |

Protección del formulario: nonce, honeypot anti-bots, límite de 5 pedidos por IP cada 10 min y validación de celular colombiano (10 dígitos, empieza por 3).

El margen descuenta el costo esperado de devoluciones: con un `r` % de pedidos que no se reciben, cada pedido entregado carga `r/(1−r) × (flete de devolución + CPA)`.

## Arrancar en local

```bash
cp .env.example .env          # pon tu número de WhatsApp en TN_WHATSAPP
docker compose up -d
./bin/setup.sh --demo         # --demo crea productos de ejemplo
```

Abre http://localhost:8080 (admin en `/wp-admin`, usuario y clave del `.env`).

Margen de todos los productos:

```bash
docker compose run --rm wpcli wp tienda-norte margen
```

## Pendiente para salir a producción
- [ ] Llaves de **Wompi** en *WooCommerce → Ajustes → Pagos* (para quien quiera pagar en línea con tarjeta, PSE o Nequi).
- [ ] Conectar **Dropi** con WooCommerce y llenar el costo proveedor de cada producto.
- [ ] Reemplazar productos, fotos y textos de ejemplo por los reales.
- [ ] Hosting con caché y backups, dominio, SSL y Cloudflare.
- [ ] Correo transaccional (SMTP) para que lleguen los avisos de pedido.
- [ ] Políticas de datos, cambios y devoluciones, términos (Ley 1581 y Estatuto del Consumidor).

## Notas
- El hook `tn_cod_order_created` se dispara con cada pedido contra entrega: ahí se engancha el envío a Dropi, a Google Sheets o a un bot de WhatsApp.
- Si la página de pago usa el checkout por bloques de WooCommerce, los ajustes de campos para Colombia se hacen desde el editor de esa página (los filtros clásicos no aplican a bloques).
