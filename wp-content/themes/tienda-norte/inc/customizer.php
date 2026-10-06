<?php
/**
 * Textos de la portada editables desde Apariencia → Personalizar.
 */

defined( 'ABSPATH' ) || exit;

function tn_hero_defaults(): array {
	return array(
		'tn_hero_eyebrow' => 'Colección 2026 · Hecho para Colombia',
		'tn_hero_title'   => 'Lo que necesitas, en tu puerta. Pagas cuando llega.',
		'tn_hero_text'    => 'Productos seleccionados para tu casa y tu día a día, con envío desde bodegas en Colombia. Sin tarjeta, sin riesgo: pagas en efectivo al recibir.',
		'tn_hero_meta'    => 'Pago contra entrega · Envío desde Colombia · Soporte por WhatsApp',
	);
}

function tn_mod( string $key ): string {
	$defaults = tn_hero_defaults();
	return (string) get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

add_action(
	'customize_register',
	static function ( WP_Customize_Manager $wp_customize ) {
		$wp_customize->add_section( 'tn_home', array( 'title' => 'Portada (Tienda Norte)', 'priority' => 30 ) );

		$labels = array(
			'tn_hero_eyebrow' => array( 'Etiqueta superior', 'text' ),
			'tn_hero_title'   => array( 'Título principal', 'textarea' ),
			'tn_hero_text'    => array( 'Texto', 'textarea' ),
			'tn_hero_meta'    => array( 'Datos de confianza (separados por ·)', 'text' ),
		);

		foreach ( tn_hero_defaults() as $key => $default ) {
			$wp_customize->add_setting( $key, array( 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ) );
			$wp_customize->add_control( $key, array( 'label' => $labels[ $key ][0], 'type' => $labels[ $key ][1], 'section' => 'tn_home' ) );
		}
	}
);
