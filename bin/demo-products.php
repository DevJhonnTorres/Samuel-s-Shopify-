<?php
/**
 * Productos de ejemplo para ver el tema funcionando. Se ejecuta con:
 *   wp eval-file bin/demo-products.php
 *
 * Es idempotente: si el SKU ya existe, no lo vuelve a crear.
 * Precios y costos son de ejemplo; reemplázalos por los reales de Dropi.
 */

defined( 'ABSPATH' ) || exit;

$demo = array(
	array(
		'sku'         => 'TN-LAMP-01',
		'name'        => 'Lámpara LED de escritorio recargable',
		'cat'         => 'Hogar',
		'regular'     => 129900,
		'sale'        => 89900,
		'cost'        => 38000,
		'featured'    => true,
		'eyebrow'     => 'Hogar · Más vendido',
		'short'       => 'Luz cálida y fría regulable, batería de 12 horas y brazo flexible. Ideal para estudiar, trabajar o leer sin cables.',
		'points'      => "3 tonos de luz y 5 niveles de brillo\nCarga USB-C · 12 h de autonomía\nGarantía de 30 días",
		'description' => "<h2>Tu luz, a tu manera</h2>\n<p>Tres tonos (cálido, neutro y frío) y cinco niveles de brillo. Cambias con un toque, sin apps ni cables.</p>\n<h2>Sin cables en tu escritorio</h2>\n<p>Batería recargable por USB-C con hasta 12 horas de uso. La mueves de la sala al cuarto cuando quieras.</p>\n<h3>Qué incluye</h3>\n<ul><li>Lámpara LED</li><li>Cable USB-C</li><li>Manual en español</li></ul>",
	),
	array(
		'sku'      => 'TN-AUD-01',
		'name'     => 'Audífonos inalámbricos con estuche',
		'cat'      => 'Tecnología',
		'regular'  => 169900,
		'sale'     => 119900,
		'cost'     => 52000,
		'featured' => true,
		'short'    => 'Bluetooth 5.3, estuche de carga y hasta 24 horas de batería en total.',
		'points'   => "Bluetooth 5.3 · conexión estable\n24 h de batería con el estuche\nMicrófono para llamadas",
	),
	array(
		'sku'      => 'TN-MAS-01',
		'name'     => 'Masajeador de cuello eléctrico',
		'cat'      => 'Bienestar',
		'regular'  => 199900,
		'sale'     => 139900,
		'cost'     => 61000,
		'featured' => true,
		'short'    => 'Calor suave y 6 modos de masaje para aliviar la tensión después del trabajo.',
		'points'   => "6 modos y 3 intensidades\nFunción de calor\nRecargable por USB",
	),
	array(
		'sku'      => 'TN-ORG-01',
		'name'     => 'Organizador giratorio de especias',
		'cat'      => 'Cocina',
		'regular'  => 84900,
		'sale'     => 59900,
		'cost'     => 27000,
		'featured' => true,
		'short'    => 'Gira 360°, ocupa poco espacio y deja todo a la mano.',
		'points'   => "Incluye 12 frascos\nGira 360°\nFácil de limpiar",
	),
);

foreach ( $demo as $item ) {
	if ( wc_get_product_id_by_sku( $item['sku'] ) ) {
		WP_CLI::log( "  = {$item['name']} (ya existe)" );
		continue;
	}

	$term = term_exists( $item['cat'], 'product_cat' );
	if ( ! $term ) {
		$term = wp_insert_term( $item['cat'], 'product_cat' );
	}

	$product = new WC_Product_Simple();
	$product->set_name( $item['name'] );
	$product->set_sku( $item['sku'] );
	$product->set_status( 'publish' );
	$product->set_regular_price( (string) $item['regular'] );
	$product->set_sale_price( (string) $item['sale'] );
	$product->set_featured( $item['featured'] );
	$product->set_short_description( $item['short'] );
	$product->set_description( $item['description'] ?? '' );
	$product->set_category_ids( array( (int) $term['term_id'] ) );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( 50 );
	$product->set_reviews_allowed( true );
	$product->update_meta_data( '_tn_supplier_cost', $item['cost'] );
	$product->update_meta_data( '_tn_key_points', $item['points'] );
	if ( ! empty( $item['eyebrow'] ) ) {
		$product->update_meta_data( '_tn_category_label', $item['eyebrow'] );
	}
	$product->save();

	WP_CLI::log( "  + {$item['name']}" );
}

WP_CLI::success( 'Productos de ejemplo listos.' );
