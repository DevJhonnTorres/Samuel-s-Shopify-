# Base de datos (Supabase)

Proyecto: `tienda-norte` (región São Paulo).

- `products`: catálogo. El público solo puede leer columnas sin costo (`cost` y `shipping_cost` no se exponen).
- `orders`: pedidos contra entrega. Nadie los lee directamente; solo el panel con la clave.
- `create_order(...)`: crea el pedido, valida celular colombiano, toma el precio de la base, descuenta stock y
  limita a 3 pedidos por celular por hora.
- `admin_orders`, `admin_set_status`, `admin_margins`: funciones del panel `/admin`; exigen la clave (guardada con bcrypt).

`seed.sql` carga/actualiza los 16 productos de `bin/catalog.json` (se puede volver a correr; actualiza por SKU).

Cambiar la clave del panel (en el SQL Editor de Supabase):

```sql
update public.app_secrets set hash = extensions.crypt('NUEVA-CLAVE', extensions.gen_salt('bf', 10)) where name = 'admin';
```
