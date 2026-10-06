<?php
/**
 * Campos extra del producto: costos para el margen y contenido de la landing.
 */

defined( 'ABSPATH' ) || exit;

class TN_Product_Fields {

	/**
	 * Meta key => [etiqueta, tipo, ayuda].
	 */
	public static function fields(): array {
		return array(
			'_tn_supplier_cost' => array( 'Costo proveedor (COP)', 'price', 'Lo que te cobra Dropi u otro proveedor por unidad.' ),
			'_tn_shipping_cost' => array( 'Costo de envío (COP)', 'price', 'Vacío = valor por defecto de Tienda Norte.' ),
			'_tn_cpa'           => array( 'Costo por compra en ads (COP)', 'price', 'Vacío = valor por defecto de Tienda Norte.' ),
			'_tn_supplier_sku'  => array( 'SKU del proveedor', 'text', 'Referencia del producto en Dropi.' ),
			'_tn_key_points'    => array( 'Puntos clave', 'textarea', 'Uno por línea. Se muestran bajo el precio.' ),
			'_tn_category_label' => array( 'Etiqueta superior', 'text', 'Ej: "Hogar · Más vendido". Vacío = categoría principal.' ),
		);
	}

	public static function init(): void {
		add_filter( 'woocommerce_product_data_tabs', array( __CLASS__, 'tab' ) );
		add_action( 'woocommerce_product_data_panels', array( __CLASS__, 'panel' ) );
		add_action( 'woocommerce_admin_process_product_object', array( __CLASS__, 'save' ) );
	}

	public static function tab( array $tabs ): array {
		$tabs['tienda_norte'] = array(
			'label'    => 'Tienda Norte',
			'target'   => 'tn_product_data',
			'class'    => array(),
			'priority' => 15,
		);
		return $tabs;
	}

	public static function panel(): void {
		echo '<div id="tn_product_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
		foreach ( self::fields() as $key => [ $label, $type, $help ] ) {
			$args = array(
				'id'          => $key,
				'label'       => $label,
				'description' => $help,
				'desc_tip'    => true,
			);
			if ( 'textarea' === $type ) {
				woocommerce_wp_textarea_input( $args + array( 'rows' => 4 ) );
			} else {
				woocommerce_wp_text_input( $args + array( 'data_type' => 'price' === $type ? 'price' : '' ) );
			}
		}
		echo '</div></div>';
	}

	public static function save( WC_Product $product ): void {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce verifica el nonce del formulario de producto.
		foreach ( self::fields() as $key => [ , $type ] ) {
			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}
			$raw = wp_unslash( $_POST[ $key ] );
			if ( 'price' === $type ) {
				$value = '' === trim( $raw ) ? '' : wc_format_decimal( $raw );
			} elseif ( 'textarea' === $type ) {
				$value = sanitize_textarea_field( $raw );
			} else {
				$value = sanitize_text_field( $raw );
			}
			$product->update_meta_data( $key, $value );
		}
		// phpcs:enable
	}

	/**
	 * Puntos clave del producto como arreglo.
	 */
	public static function key_points( WC_Product $product ): array {
		$raw = (string) $product->get_meta( '_tn_key_points' );
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r?\n|\\\\n/', $raw ) ) ) );
	}
}
