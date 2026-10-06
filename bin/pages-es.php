<?php
/**
 * Títulos y URLs en español para las páginas de WooCommerce.
 *   wp eval-file bin/pages-es.php
 */

defined( 'ABSPATH' ) || exit;

$pages = array(
	'woocommerce_shop_page_id'      => array( 'Tienda', 'tienda' ),
	'woocommerce_cart_page_id'      => array( 'Carrito', 'carrito' ),
	'woocommerce_checkout_page_id'  => array( 'Finalizar compra', 'finalizar-compra' ),
	'woocommerce_myaccount_page_id' => array( 'Mi cuenta', 'mi-cuenta' ),
	'woocommerce_refund_returns_page_id' => array( 'Cambios y devoluciones', 'cambios-y-devoluciones' ),
	'wp_page_for_privacy_policy'    => array( 'Política de datos', 'politica-de-datos' ),
);

foreach ( $pages as $option => [ $title, $slug ] ) {
	$id = (int) get_option( $option );
	if ( ! $id || ! get_post( $id ) ) {
		continue;
	}
	wp_update_post(
		array(
			'ID'         => $id,
			'post_title' => $title,
			'post_name'  => $slug,
		)
	);
	WP_CLI::log( "  {$title} → /{$slug}/" );
}

// Página de ejemplo de WordPress: no sirve en una tienda.
$sample = get_page_by_path( 'sample-page' );
if ( $sample ) {
	wp_delete_post( $sample->ID, true );
}
