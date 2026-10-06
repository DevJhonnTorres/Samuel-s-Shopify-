<?php
/**
 * Integración con WooCommerce.
 */

defined( 'ABSPATH' ) || exit;

// Solo usamos la estructura de WooCommerce; los colores y la tipografía son del tema.
add_filter(
	'woocommerce_enqueue_styles',
	static function ( array $styles ): array {
		unset( $styles['woocommerce-general'] );
		return $styles;
	}
);

// Contenedores propios en lugar de los de WooCommerce.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action(
	'woocommerce_before_main_content',
	static function () {
		echo is_product() ? '<main id="main" class="tn-main tn-main--product">' : '<main id="main" class="tn-main tn-container tn-shop">';
	},
	10
);
add_action(
	'woocommerce_after_main_content',
	static function () {
		echo '</main>';
	},
	10
);

// Sin migas de pan en la landing de producto: menos distracciones para el tráfico de anuncios.
add_action(
	'wp',
	static function () {
		if ( is_product() ) {
			remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
		}
	}
);

add_filter( 'loop_shop_columns', static fn() => 4 );
add_filter( 'loop_shop_per_page', static fn() => 12 );

// Contador del carrito que se actualiza solo.
add_filter(
	'woocommerce_add_to_cart_fragments',
	static function ( array $fragments ): array {
		$fragments['span.tn-cart-count'] = '<span class="tn-cart-count">' . esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ) . '</span>';
		return $fragments;
	}
);

/**
 * Etiqueta superior del producto (meta propia o categoría principal).
 */
function tn_product_eyebrow( WC_Product $product ): string {
	$label = (string) $product->get_meta( '_tn_category_label' );
	if ( $label ) {
		return $label;
	}
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
}

/**
 * Imagen del producto o recuadro de espacio reservado.
 */
function tn_product_image( WC_Product $product, string $size = 'woocommerce_thumbnail', string $class = '' ): string {
	if ( $product->get_image_id() ) {
		return wp_get_attachment_image( $product->get_image_id(), $size, false, array( 'class' => $class ) );
	}
	return '<span class="tn-placeholder ' . esc_attr( $class ) . '">Foto producto</span>';
}

/**
 * Precio con precio anterior tachado y porcentaje de descuento.
 */
function tn_price_block( WC_Product $product, string $size = 'md' ): void {
	$discount = function_exists( 'tn_discount_percent' ) ? tn_discount_percent( $product ) : 0;
	echo '<div class="tn-price tn-price--' . esc_attr( $size ) . '">';
	echo '<span class="tn-price__now">' . wp_kses_post( wc_price( $product->get_price() ) ) . '</span>';
	if ( $product->is_on_sale() && $product->get_regular_price() ) {
		echo '<del class="tn-price__old">' . wp_kses_post( wc_price( $product->get_regular_price() ) ) . '</del>';
		if ( $discount && 'sm' !== $size ) {
			echo '<span class="tn-price__tag">-' . esc_html( $discount ) . ' %</span>';
		}
	}
	echo '</div>';
}
