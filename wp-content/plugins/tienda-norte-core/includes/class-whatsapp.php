<?php
/**
 * Botón "Confirmar por WhatsApp" en el admin de pedidos, con el mensaje listo.
 */

defined( 'ABSPATH' ) || exit;

class TN_WhatsApp {

	public static function init(): void {
		// Lista de pedidos: HPOS y tabla clásica.
		add_filter( 'manage_woocommerce_page_wc-orders_columns', array( __CLASS__, 'column' ), 20 );
		add_action( 'manage_woocommerce_page_wc-orders_custom_column', array( __CLASS__, 'render_hpos' ), 10, 2 );
		add_filter( 'manage_edit-shop_order_columns', array( __CLASS__, 'column' ), 20 );
		add_action( 'manage_shop_order_posts_custom_column', array( __CLASS__, 'render_legacy' ), 10, 2 );

		add_action( 'woocommerce_admin_order_data_after_billing_address', array( __CLASS__, 'order_box' ) );
	}

	/**
	 * Mensaje de confirmación para el cliente.
	 */
	public static function confirmation_message( WC_Order $order ): string {
		$items = array();
		foreach ( $order->get_items() as $item ) {
			$items[] = $item->get_quantity() . ' × ' . $item->get_name();
		}
		return sprintf(
			"Hola %1\$s, te escribimos de %2\$s para confirmar tu pedido #%3\$s:\n\n%4\$s\nTotal a pagar al recibir: %5\$s\nDirección: %6\$s, %7\$s\n\n¿Confirmas que lo recibes en esa dirección? Responde SÍ y lo despachamos hoy.",
			$order->get_billing_first_name(),
			get_bloginfo( 'name' ),
			$order->get_order_number(),
			implode( "\n", $items ),
			wp_strip_all_tags( html_entity_decode( wc_price( $order->get_total() ) ) ),
			$order->get_shipping_address_1(),
			$order->get_shipping_city()
		);
	}

	public static function link( WC_Order $order ): string {
		$phone = tn_normalize_co_mobile( (string) $order->get_billing_phone() );
		if ( ! $phone ) {
			return '';
		}
		return tn_whatsapp_url( self::confirmation_message( $order ), $phone );
	}

	public static function column( array $columns ): array {
		$columns['tn_whatsapp'] = 'WhatsApp';
		return $columns;
	}

	public static function render_hpos( string $column, $order ): void {
		if ( 'tn_whatsapp' === $column && $order instanceof WC_Order ) {
			self::render_cell( $order );
		}
	}

	public static function render_legacy( string $column, int $post_id ): void {
		if ( 'tn_whatsapp' === $column ) {
			$order = wc_get_order( $post_id );
			if ( $order ) {
				self::render_cell( $order );
			}
		}
	}

	private static function render_cell( WC_Order $order ): void {
		$url = self::link( $order );
		if ( ! $url ) {
			echo '—';
			return;
		}
		$label = $order->has_status( 'por-confirmar' ) ? 'Confirmar' : 'Escribir';
		printf( '<a class="button button-small" href="%s" target="_blank" rel="noopener">%s</a>', esc_url( $url ), esc_html( $label ) );
	}

	public static function order_box( WC_Order $order ): void {
		$url = self::link( $order );
		if ( ! $url ) {
			return;
		}
		printf(
			'<p><a class="button button-primary" href="%s" target="_blank" rel="noopener">Confirmar por WhatsApp</a></p>',
			esc_url( $url )
		);
	}
}
