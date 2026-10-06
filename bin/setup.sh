#!/usr/bin/env bash
# Instala y configura la tienda en el entorno local.
#
#   docker compose up -d
#   ./bin/setup.sh            # instalación + configuración
#   ./bin/setup.sh --demo     # además crea productos de ejemplo
#
# Sin Docker, apunta WP a tu propio wp-cli:
#   WP="wp --path=/ruta/a/wordpress" SCRIPTS_DIR=./bin ./bin/setup.sh --demo
set -euo pipefail

cd "$(dirname "$0")/.."

if [[ -f .env ]]; then
	set -a
	# shellcheck disable=SC1091
	source .env
	set +a
fi

WP=${WP:-"docker compose run --rm wpcli wp"}
SCRIPTS_DIR=${SCRIPTS_DIR:-/scripts}
WP_URL=${WP_URL:-http://localhost:8080}
WP_ADMIN_USER=${WP_ADMIN_USER:-admin}
WP_ADMIN_PASSWORD=${WP_ADMIN_PASSWORD:-admin}
WP_ADMIN_EMAIL=${WP_ADMIN_EMAIL:-admin@example.com}
TN_WHATSAPP=${TN_WHATSAPP:-}
DEMO=0
[[ "${1:-}" == "--demo" ]] && DEMO=1

wp() { $WP "$@"; }

echo "→ Esperando WordPress…"
for _ in {1..30}; do
	if wp core version >/dev/null 2>&1; then break; fi
	sleep 2
done

if ! wp core is-installed >/dev/null 2>&1; then
	echo "→ Instalando WordPress"
	wp core install --url="$WP_URL" --title="Tienda Norte" \
		--admin_user="$WP_ADMIN_USER" --admin_password="$WP_ADMIN_PASSWORD" \
		--admin_email="$WP_ADMIN_EMAIL" --skip-email
fi

echo "→ Idioma y zona horaria"
wp language core install es_CO --activate || echo "  (no se pudo instalar es_CO; se sigue en inglés)"
wp option update timezone_string "America/Bogota"
wp option update date_format "j \\d\\e F \\d\\e Y"
wp option update blogdescription "Productos útiles con pago contra entrega en toda Colombia."
wp rewrite structure "/%postname%/" --hard

echo "→ Plugins"
wp plugin is-installed woocommerce || wp plugin install woocommerce
wp plugin activate woocommerce
wp plugin is-installed wompi-portal-de-pagos || wp plugin install wompi-portal-de-pagos || echo "  (no se pudo instalar Wompi; instálalo desde el admin)"
wp plugin activate wompi-portal-de-pagos || true
wp plugin activate tienda-norte-core
wp theme activate tienda-norte

echo "→ WooCommerce para Colombia (COP, sin decimales)"
wp option update woocommerce_default_country "CO:CO-DC"
wp option update woocommerce_currency "COP"
wp option update woocommerce_currency_pos "left"
wp option update woocommerce_price_thousand_sep "."
wp option update woocommerce_price_decimal_sep ","
wp option update woocommerce_price_num_decimals 0
wp option update woocommerce_specific_allowed_countries '["CO"]' --format=json
wp option update woocommerce_allowed_countries "specific"
wp option update woocommerce_ship_to_countries ""
wp option update woocommerce_calc_taxes "no"
wp option update woocommerce_enable_reviews "yes"
wp option update woocommerce_review_rating_verification_required "yes"
wp option update woocommerce_coming_soon "no"
wp option update woocommerce_onboarding_profile '{"skipped":true}' --format=json
wp option update woocommerce_cod_settings '{"enabled":"yes","title":"Pago contra entrega","description":"Pagas en efectivo cuando recibes tu pedido.","instructions":"Te escribiremos por WhatsApp para confirmar. Pagas en efectivo al recibir.","enable_for_methods":[],"enable_for_virtual":"no"}' --format=json
wp wc tool run install_pages --user="$WP_ADMIN_USER" >/dev/null || true

echo "→ URLs en español"
wp language plugin install woocommerce es_CO || true
wp option update woocommerce_permalinks '{"product_base":"/producto","category_base":"categoria","tag_base":"etiqueta","attribute_base":"","use_verbose_page_rules":false}' --format=json
wp eval-file "$SCRIPTS_DIR/pages-es.php"
wp rewrite flush --hard

echo "→ Ajustes de Tienda Norte"
[[ -n "$TN_WHATSAPP" ]] && wp option update tn_whatsapp "$TN_WHATSAPP"

if [[ $DEMO -eq 1 ]]; then
	echo "→ Catálogo (bin/catalog.json)"
	wp eval-file "$SCRIPTS_DIR/demo-products.php"
fi

echo
echo "✓ Listo: $WP_URL  (admin: $WP_URL/wp-admin  usuario: $WP_ADMIN_USER)"
echo "  Pendiente: llaves de Wompi en WooCommerce → Ajustes → Pagos."
