<?php
/**
 * Margen real por pedido:
 * precio − costo proveedor − envío − costo por compra en ads − costo esperado de devoluciones.
 */

defined( 'ABSPATH' ) || exit;

class TN_Margin {

	public static function init(): void {
		add_filter( 'manage_edit-product_columns', array( __CLASS__, 'column' ), 20 );
		add_action( 'manage_product_posts_custom_column', array( __CLASS__, 'render_column' ), 10, 2 );
		add_action( 'admin_head', array( __CLASS__, 'admin_css' ) );
	}

	/**
	 * Desglose del margen de un producto.
	 *
	 * @return array{price:float,supplier:float,shipping:float,cpa:float,returns:float,margin:float,percent:float,complete:bool}
	 */
	public static function calculate( WC_Product $product ): array {
		$price    = (float) $product->get_price();
		$supplier = $product->get_meta( '_tn_supplier_cost' );
		$shipping = $product->get_meta( '_tn_shipping_cost' );
		$cpa      = $product->get_meta( '_tn_cpa' );

		$shipping = '' === $shipping ? (float) TN_Settings::get( 'tn_default_ship_cost' ) : (float) $shipping;
		$cpa      = '' === $cpa ? (float) TN_Settings::get( 'tn_default_cpa' ) : (float) $cpa;

		// Cada pedido entregado "carga" con la parte proporcional de los que se devuelven.
		$rate    = min( 95, max( 0, (float) TN_Settings::get( 'tn_return_rate' ) ) ) / 100;
		$returns = $rate > 0 ? ( $rate / ( 1 - $rate ) ) * ( (float) TN_Settings::get( 'tn_return_cost' ) + $cpa ) : 0.0;

		$margin = $price - (float) $supplier - $shipping - $cpa - $returns;

		return array(
			'price'    => $price,
			'supplier' => (float) $supplier,
			'shipping' => $shipping,
			'cpa'      => $cpa,
			'returns'  => round( $returns ),
			'margin'   => round( $margin ),
			'percent'  => $price > 0 ? round( $margin / $price * 100, 1 ) : 0.0,
			'complete' => '' !== $supplier && $price > 0,
		);
	}

	public static function column( array $columns ): array {
		$out = array();
		foreach ( $columns as $key => $label ) {
			$out[ $key ] = $label;
			if ( 'price' === $key ) {
				$out['tn_margin'] = 'Margen real';
			}
		}
		return $out;
	}

	public static function render_column( string $column, int $post_id ): void {
		if ( 'tn_margin' !== $column ) {
			return;
		}
		$product = wc_get_product( $post_id );
		if ( ! $product ) {
			return;
		}
		$m = self::calculate( $product );
		if ( ! $m['complete'] ) {
			echo '<span class="tn-margin tn-margin--na" title="Falta el costo proveedor">—</span>';
			return;
		}
		$class = $m['margin'] <= 0 ? 'bad' : ( $m['percent'] < 15 ? 'warn' : 'ok' );
		$title = sprintf(
			'Proveedor %s · Envío %s · Ads %s · Devoluciones %s',
			wc_price( $m['supplier'] ),
			wc_price( $m['shipping'] ),
			wc_price( $m['cpa'] ),
			wc_price( $m['returns'] )
		);
		printf(
			'<span class="tn-margin tn-margin--%1$s" title="%2$s">%3$s <small>(%4$s%%)</small></span>',
			esc_attr( $class ),
			esc_attr( wp_strip_all_tags( $title ) ),
			wp_kses_post( wc_price( $m['margin'] ) ),
			esc_html( number_format_i18n( $m['percent'], 1 ) )
		);
	}

	public static function admin_css(): void {
		$screen = get_current_screen();
		if ( ! $screen || 'edit-product' !== $screen->id ) {
			return;
		}
		echo '<style>.tn-margin{font-weight:600}.tn-margin--ok{color:#2c7a4f}.tn-margin--warn{color:#8a7443}.tn-margin--bad{color:#b3372d}.tn-margin--na{color:#8c8f94}.column-tn_margin{width:11%}</style>';
	}
}
