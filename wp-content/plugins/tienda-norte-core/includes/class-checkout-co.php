<?php
/**
 * Ajustes del checkout clásico para Colombia (carrito normal + Wompi).
 *
 * El checkout por bloques de WooCommerce no usa estos filtros: si la página
 * de pago usa bloques, configura los campos desde el editor de esa página.
 */

defined( 'ABSPATH' ) || exit;

class TN_Checkout_CO {

	public static function init(): void {
		add_filter( 'woocommerce_default_address_fields', array( __CLASS__, 'address_fields' ) );
		add_filter( 'woocommerce_billing_fields', array( __CLASS__, 'billing_fields' ) );
		add_action( 'woocommerce_after_checkout_validation', array( __CLASS__, 'validate_phone' ), 10, 2 );
	}

	public static function address_fields( array $fields ): array {
		if ( isset( $fields['postcode'] ) ) {
			$fields['postcode']['required'] = false;
			$fields['postcode']['hidden']   = true;
			$fields['postcode']['class'][]  = 'tn-hidden';
		}
		if ( isset( $fields['company'] ) ) {
			unset( $fields['company'] );
		}
		if ( isset( $fields['state'] ) ) {
			$fields['state']['label'] = 'Departamento';
		}
		if ( isset( $fields['city'] ) ) {
			$fields['city']['label'] = 'Ciudad o municipio';
		}
		if ( isset( $fields['address_2'] ) ) {
			$fields['address_2']['placeholder'] = 'Barrio, apto, torre (opcional)';
		}
		return $fields;
	}

	public static function billing_fields( array $fields ): array {
		if ( isset( $fields['billing_phone'] ) ) {
			$fields['billing_phone']['required'] = true;
			$fields['billing_phone']['label']    = 'Celular (WhatsApp)';
			$fields['billing_phone']['priority'] = 25;
		}
		return $fields;
	}

	public static function validate_phone( array $data, WP_Error $errors ): void {
		if ( 'CO' === ( $data['billing_country'] ?? '' ) && ! empty( $data['billing_phone'] ) && ! tn_normalize_co_mobile( $data['billing_phone'] ) ) {
			$errors->add( 'billing_phone', 'Escribe un celular colombiano válido (10 dígitos, empieza por 3).' );
		}
	}
}
