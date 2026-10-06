<?php
/**
 * Funciones de plantilla. No dependen del plugin: si no está activo, degradan con gracia.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lee una opción del plugin Tienda Norte – Core con valor de respaldo.
 */
function tn_option( string $key, $fallback = '' ) {
	if ( class_exists( 'TN_Settings' ) ) {
		return TN_Settings::get( $key );
	}
	return get_option( $key, $fallback );
}

/**
 * Enlace de WhatsApp de la tienda, o '' si no hay número configurado.
 */
function tn_theme_whatsapp_url( string $message = '' ): string {
	if ( function_exists( 'tn_whatsapp_url' ) && function_exists( 'tn_whatsapp_number' ) && tn_whatsapp_number() ) {
		return tn_whatsapp_url( $message );
	}
	return '';
}

/**
 * Logo de texto con la marca cuadrada, o el logo personalizado si existe.
 */
function tn_site_logo(): void {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="tn-logo" href="%s" rel="home"><span class="tn-logo__mark" aria-hidden="true"></span>%s</a>',
		esc_url( home_url( '/' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);
}

/**
 * Menú principal; si no hay menú asignado, muestra las categorías de producto.
 */
function tn_primary_nav(): void {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'tn-nav__list',
				'depth'          => 1,
			)
		);
		return;
	}
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return;
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'number'     => 7,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( is_wp_error( $terms ) || ! $terms ) {
		return;
	}
	echo '<ul class="tn-nav__list">';
	foreach ( $terms as $term ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( get_term_link( $term ) ), esc_html( $term->name ) );
	}
	echo '</ul>';
}

/**
 * Los cuatro beneficios de la tienda (franja de confianza).
 */
function tn_benefits(): array {
	return apply_filters(
		'tn_benefits',
		array(
			array( 'Pago contra entrega', 'Pagas en efectivo cuando el pedido llega a tu puerta.' ),
			array( 'Envío en ' . tn_option( 'tn_delivery_days', '1–5 días hábiles' ), 'Despachamos desde bodegas en Colombia.' ),
			array( 'Garantía de 30 días', 'Si algo falla, te lo cambiamos sin preguntas.' ),
			array( 'Soporte por WhatsApp', 'Confirmamos tu pedido y respondemos en minutos.' ),
		)
	);
}

/**
 * Preguntas frecuentes de la landing de producto.
 */
function tn_faq(): array {
	return apply_filters(
		'tn_faq',
		array(
			array( '¿Cómo pago?', 'En efectivo, cuando la transportadora te entrega el pedido. No necesitas tarjeta.' ),
			array( '¿Cuánto tarda el envío?', 'Entre ' . tn_option( 'tn_delivery_days', '1–5 días hábiles' ) . ' según tu ciudad.' ),
			array( '¿Y si no me gusta o llega dañado?', 'Tienes 30 días de garantía. Escríbenos por WhatsApp y lo cambiamos.' ),
			array( '¿Envían a mi municipio?', 'Enviamos a casi todos los municipios de Colombia. Si tienes dudas, escríbenos antes de pedir.' ),
		)
	);
}

/**
 * Atajos seguros cuando WooCommerce no está activo.
 */
function tn_is_product(): bool {
	return function_exists( 'is_product' ) && is_product();
}

function tn_is_checkout(): bool {
	return function_exists( 'is_checkout' ) && is_checkout();
}
