<?php
/**
 * Funciones de apoyo compartidas por el plugin y el tema.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Número de WhatsApp de la tienda en formato internacional (solo dígitos).
 */
function tn_whatsapp_number(): string {
	return preg_replace( '/\D+/', '', (string) get_option( 'tn_whatsapp', '' ) );
}

/**
 * Enlace wa.me con mensaje prellenado.
 *
 * @param string $message Texto del mensaje.
 * @param string $number  Número destino; por defecto el de la tienda.
 */
function tn_whatsapp_url( string $message = '', string $number = '' ): string {
	$number = $number ? preg_replace( '/\D+/', '', $number ) : tn_whatsapp_number();
	$url    = 'https://wa.me/' . $number;
	return $message ? $url . '?text=' . rawurlencode( $message ) : $url;
}

/**
 * Normaliza un celular colombiano a 57XXXXXXXXXX. Devuelve '' si no es válido.
 */
function tn_normalize_co_mobile( string $phone ): string {
	$digits = preg_replace( '/\D+/', '', $phone );
	if ( 12 === strlen( $digits ) && str_starts_with( $digits, '57' ) ) {
		$digits = substr( $digits, 2 );
	}
	if ( 10 !== strlen( $digits ) || '3' !== $digits[0] ) {
		return '';
	}
	return '57' . $digits;
}

/**
 * Porcentaje de descuento de un producto en oferta (0 si no aplica).
 */
function tn_discount_percent( WC_Product $product ): int {
	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();
	if ( $regular <= 0 || $sale <= 0 || $sale >= $regular ) {
		return 0;
	}
	return (int) round( ( 1 - $sale / $regular ) * 100 );
}
