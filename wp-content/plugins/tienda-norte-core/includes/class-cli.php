<?php
/**
 * Comandos WP-CLI de la tienda.
 */

defined( 'ABSPATH' ) || exit;

class TN_CLI {

	/**
	 * Muestra el margen real de cada producto publicado.
	 *
	 * ## OPTIONS
	 *
	 * [--format=<format>]
	 * : table, csv o json.
	 * ---
	 * default: table
	 * ---
	 *
	 * ## EXAMPLES
	 *
	 *     wp tienda-norte margen
	 *     wp tienda-norte margen --format=csv > margenes.csv
	 *
	 * @when after_wp_load
	 */
	public function margen( $args, $assoc_args ): void {
		$rows = array();
		foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => -1 ) ) as $product ) {
			$m      = TN_Margin::calculate( $product );
			$rows[] = array(
				'id'           => $product->get_id(),
				'producto'     => $product->get_name(),
				'precio'       => $m['price'],
				'proveedor'    => $m['complete'] ? $m['supplier'] : '—',
				'envio'        => $m['shipping'],
				'ads'          => $m['cpa'],
				'devoluciones' => $m['returns'],
				'margen'       => $m['complete'] ? $m['margin'] : '—',
				'margen_%'     => $m['complete'] ? $m['percent'] : '—',
			);
		}
		usort( $rows, static fn( $a, $b ) => ( is_numeric( $b['margen'] ) ? $b['margen'] : PHP_INT_MIN ) <=> ( is_numeric( $a['margen'] ) ? $a['margen'] : PHP_INT_MIN ) );
		WP_CLI\Utils\format_items( $assoc_args['format'] ?? 'table', $rows, array_keys( $rows[0] ?? array( 'id' => 0 ) ) );
	}
}
