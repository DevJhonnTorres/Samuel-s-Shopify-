<?php
/**
 * Estado "Por confirmar": pedidos contra entrega que aún no se han confirmado
 * por WhatsApp. Solo se despachan al proveedor después de confirmarlos.
 */

defined( 'ABSPATH' ) || exit;

class TN_Order_Status {

	const STATUS = 'wc-por-confirmar';

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_filter( 'wc_order_statuses', array( __CLASS__, 'add_to_list' ) );
		add_filter( 'woocommerce_valid_order_statuses_for_payment_complete', array( __CLASS__, 'allow' ) );
		add_filter( 'woocommerce_order_is_pending_statuses', array( __CLASS__, 'pending' ) );
		add_filter( 'bulk_actions-edit-shop_order', array( __CLASS__, 'bulk_actions' ) );
		add_filter( 'bulk_actions-woocommerce_page_wc-orders', array( __CLASS__, 'bulk_actions' ) );
	}

	public static function register(): void {
		register_post_status(
			self::STATUS,
			array(
				'label'                     => 'Por confirmar',
				'public'                    => false,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				/* translators: %s: number of orders */
				'label_count'               => _n_noop( 'Por confirmar <span class="count">(%s)</span>', 'Por confirmar <span class="count">(%s)</span>', 'tienda-norte' ),
			)
		);
	}

	public static function add_to_list( array $statuses ): array {
		$out = array();
		foreach ( $statuses as $key => $label ) {
			if ( 'wc-processing' === $key ) {
				$out[ self::STATUS ] = 'Por confirmar';
			}
			$out[ $key ] = $label;
		}
		return $out;
	}

	public static function allow( array $statuses ): array {
		$statuses[] = 'por-confirmar';
		return $statuses;
	}

	public static function pending( array $statuses ): array {
		$statuses[] = 'por-confirmar';
		return $statuses;
	}

	public static function bulk_actions( array $actions ): array {
		$actions['mark_processing'] = 'Marcar como confirmado (procesando)';
		return $actions;
	}
}
