-- Esquema de la tienda (aplicado en Supabase como migración "tienda_schema").
create extension if not exists pgcrypto with schema extensions;

create table public.products (
  id uuid primary key default gen_random_uuid(),
  sku text not null unique,
  slug text not null unique,
  name text not null,
  category text not null,
  eyebrow text,
  short text not null default '',
  points text[] not null default '{}',
  sections jsonb not null default '[]',
  includes text[] not null default '{}',
  regular_price integer not null check (regular_price > 0),
  sale_price integer check (sale_price > 0),
  cost integer,
  shipping_cost integer,
  stock integer not null default 50 check (stock >= 0),
  featured boolean not null default false,
  active boolean not null default true,
  image_url text,
  sort integer not null default 0,
  created_at timestamptz not null default now()
);

create table public.orders (
  id bigint generated always as identity primary key,
  created_at timestamptz not null default now(),
  status text not null default 'por_confirmar'
    check (status in ('por_confirmar','confirmado','despachado','entregado','devuelto','cancelado')),
  product_id uuid references public.products(id) on delete set null,
  product_name text not null,
  unit_price integer not null,
  quantity integer not null check (quantity between 1 and 5),
  total integer not null,
  customer_name text not null,
  phone text not null,
  department text not null,
  city text not null,
  address text not null
);
create index orders_created_at_idx on public.orders (created_at desc);
create index orders_phone_created_idx on public.orders (phone, created_at desc);
create index orders_product_id_idx on public.orders (product_id);

-- Clave del panel de pedidos (solo el hash).
create table public.app_secrets (
  name text primary key,
  hash text not null
);

alter table public.products enable row level security;
alter table public.orders enable row level security;
alter table public.app_secrets enable row level security;

-- Público: lee productos activos, sin columnas internas (costo y envío).
create policy "productos activos visibles" on public.products
  for select to anon, authenticated using (active);
revoke all on public.products from anon, authenticated;
grant select (id, sku, slug, name, category, eyebrow, short, points, sections, includes,
              regular_price, sale_price, stock, featured, image_url, sort)
  on public.products to anon, authenticated;
revoke all on public.orders from anon, authenticated;
revoke all on public.app_secrets from anon, authenticated;

-- Crear pedido contra entrega: valida datos, toma el precio de la base y descuenta stock.
create or replace function public.create_order(
  p_product_id uuid, p_quantity integer, p_name text, p_phone text,
  p_department text, p_city text, p_address text
) returns table (order_id bigint, total integer)
language plpgsql security definer set search_path = '' as $$
declare
  v_product public.products%rowtype;
  v_phone text := regexp_replace(coalesce(p_phone, ''), '\D', '', 'g');
  v_price integer;
  v_id bigint;
begin
  if length(v_phone) = 12 and left(v_phone, 2) = '57' then v_phone := substr(v_phone, 3); end if;
  if length(v_phone) <> 10 or left(v_phone, 1) <> '3' then raise exception 'phone'; end if;
  if length(trim(coalesce(p_name, ''))) < 3 then raise exception 'name'; end if;
  if length(trim(coalesce(p_department, ''))) < 3 then raise exception 'state'; end if;
  if length(trim(coalesce(p_city, ''))) < 2 then raise exception 'city'; end if;
  if length(trim(coalesce(p_address, ''))) < 6 then raise exception 'address'; end if;
  if p_quantity is null or p_quantity < 1 or p_quantity > 5 then raise exception 'quantity'; end if;

  if (select count(*) from public.orders o
      where o.phone = '57' || v_phone and o.created_at > now() - interval '1 hour') >= 3 then
    raise exception 'rate';
  end if;

  select * into v_product from public.products where id = p_product_id and active for update;
  if not found then raise exception 'product'; end if;
  if v_product.stock < p_quantity then raise exception 'stock'; end if;

  v_price := coalesce(v_product.sale_price, v_product.regular_price);

  insert into public.orders (product_id, product_name, unit_price, quantity, total,
                             customer_name, phone, department, city, address)
  values (v_product.id, v_product.name, v_price, p_quantity, v_price * p_quantity,
          left(trim(p_name), 120), '57' || v_phone, left(trim(p_department), 60),
          left(trim(p_city), 80), left(trim(p_address), 200))
  returning id into v_id;

  update public.products set stock = stock - p_quantity where id = v_product.id;

  return query select v_id, v_price * p_quantity;
end $$;

-- Panel: requiere la clave.
create or replace function public.admin_check(p_key text) returns boolean
language sql security definer set search_path = '' stable as $$
  select exists (select 1 from public.app_secrets
                 where name = 'admin' and hash = extensions.crypt(p_key, hash));
$$;

create or replace function public.admin_orders(p_key text)
returns setof public.orders
language plpgsql security definer set search_path = '' stable as $$
begin
  if not public.admin_check(p_key) then raise exception 'auth'; end if;
  return query select * from public.orders order by created_at desc limit 500;
end $$;

create or replace function public.admin_set_status(p_key text, p_id bigint, p_status text)
returns void
language plpgsql security definer set search_path = '' as $$
declare v_old public.orders%rowtype;
begin
  if not public.admin_check(p_key) then raise exception 'auth'; end if;
  select * into v_old from public.orders where id = p_id for update;
  if not found then raise exception 'order'; end if;
  update public.orders set status = p_status where id = p_id;
  -- Si se cancela o devuelve, vuelve el stock.
  if p_status in ('cancelado','devuelto') and v_old.status not in ('cancelado','devuelto') then
    update public.products set stock = stock + v_old.quantity where id = v_old.product_id;
  end if;
end $$;

create or replace function public.admin_margins(p_key text)
returns table (name text, price integer, cost integer, margin integer, margin_pct numeric)
language plpgsql security definer set search_path = '' stable as $$
begin
  if not public.admin_check(p_key) then raise exception 'auth'; end if;
  -- precio − costo − envío (12.000 por defecto) − anuncios (25.000) − devoluciones (20 %: 0,25 × (15.000 + 25.000))
  return query
    select p.name, coalesce(p.sale_price, p.regular_price), p.cost,
           (coalesce(p.sale_price, p.regular_price) - coalesce(p.cost, 0) - coalesce(p.shipping_cost, 12000) - 25000 - 10000)::integer,
           round(100.0 * (coalesce(p.sale_price, p.regular_price) - coalesce(p.cost, 0) - coalesce(p.shipping_cost, 12000) - 25000 - 10000)
                 / coalesce(p.sale_price, p.regular_price), 1)
    from public.products p order by 4 desc;
end $$;

revoke all on function public.create_order(uuid, integer, text, text, text, text, text) from public;
revoke all on function public.admin_check(text) from public, anon, authenticated;
revoke all on function public.admin_orders(text) from public;
revoke all on function public.admin_set_status(text, bigint, text) from public;
revoke all on function public.admin_margins(text) from public;
grant execute on function public.create_order(uuid, integer, text, text, text, text, text) to anon, authenticated;
grant execute on function public.admin_orders(text) to anon, authenticated;
grant execute on function public.admin_set_status(text, bigint, text) to anon, authenticated;
grant execute on function public.admin_margins(text) to anon, authenticated;

-- Clave del panel (reemplaza CLAVE):
-- insert into public.app_secrets (name, hash) values ('admin', extensions.crypt('CLAVE', extensions.gen_salt('bf', 10)));
