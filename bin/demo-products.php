<?php
/**
 * Carga el catálogo de bin/catalog.json en WooCommerce:
 *   wp eval-file bin/demo-products.php
 *
 * Crea o actualiza por SKU (se puede correr varias veces).
 * Precios y costos son estimados de mercado; reemplázalos por los reales de Dropi.
 */

defined( 'ABSPATH' ) || exit;

$catalog = json_decode( (string) file_get_contents( __DIR__ . '/catalog.json' ), true );
if ( ! is_array( $catalog ) ) {
	WP_CLI::error( 'No se pudo leer bin/catalog.json' );
}

/**
 * Descripción larga en HTML a partir de las secciones del catálogo.
 */
$build_description = static function ( array $item ): string {
	$html = '';
	foreach ( $item['sections'] ?? array() as [ $title, $text ] ) {
		$html .= '<h2>' . esc_html( $title ) . "</h2>\n<p>" . esc_html( $text ) . "</p>\n";
	}
	if ( ! empty( $item['includes'] ) ) {
		$html .= "<h3>Qué incluye</h3>\n<ul>";
		foreach ( $item['includes'] as $line ) {
			$html .= '<li>' . esc_html( $line ) . '</li>';
		}
		$html .= "</ul>\n";
	}
	return $html;
};

$created = 0;
$updated = 0;

foreach ( $catalog as $item ) {
	$term = term_exists( $item['cat'], 'product_cat' );
	if ( ! $term ) {
		$term = wp_insert_term( $item['cat'], 'product_cat' );
	}

	$id      = wc_get_product_id_by_sku( $item['sku'] );
	$product = $id ? wc_get_product( $id ) : new WC_Product_Simple();
	$is_new  = ! $id;

	$product->set_name( $item['name'] );
	$product->set_sku( $item['sku'] );
	$product->set_status( 'publish' );
	$product->set_regular_price( (string) $item['regular'] );
	$product->set_sale_price( (string) $item['sale'] );
	$product->set_featured( (bool) $item['featured'] );
	$product->set_short_description( $item['short'] );
	$product->set_description( $build_description( $item ) );
	$product->set_category_ids( array( (int) $term['term_id'] ) );
	$product->set_reviews_allowed( true );
	if ( $is_new ) {
		$product->set_manage_stock( true );
		$product->set_stock_quantity( 50 );
	}
	$product->update_meta_data( '_tn_supplier_cost', $item['cost'] );
	$product->update_meta_data( '_tn_shipping_cost', $item['shipping'] ?? '' );
	$product->update_meta_data( '_tn_key_points', implode( "\n", $item['points'] ) );
	$product->update_meta_data( '_tn_category_label', $item['eyebrow'] ?? '' );
	$product->save();

	$is_new ? $created++ : $updated++;
	WP_CLI::log( ( $is_new ? '  + ' : '  ~ ' ) . $item['name'] );
}

WP_CLI::success( "Catálogo listo: {$created} creados, {$updated} actualizados." );
