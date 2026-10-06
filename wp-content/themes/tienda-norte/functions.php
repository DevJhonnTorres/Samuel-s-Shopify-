<?php
/**
 * Tienda Norte – configuración del tema.
 */

defined( 'ABSPATH' ) || exit;

define( 'TN_THEME_VERSION', '0.1.0' );

require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/customizer.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once get_template_directory() . '/inc/woocommerce.php';
}

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'custom-logo', array( 'height' => 44, 'width' => 200, 'flex-width' => true ) );
		add_theme_support( 'responsive-embeds' );

		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 600,
				'single_image_width'    => 1200,
			)
		);

		register_nav_menus(
			array(
				'primary' => 'Menú principal',
				'footer'  => 'Menú del pie',
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style(
			'tn-fonts',
			'https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&family=Source+Serif+4:opsz,wght@8..60,600&display=swap',
			array(),
			null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts maneja su propia versión.
		);
		wp_enqueue_style( 'tn-main', get_template_directory_uri() . '/assets/css/main.css', array( 'tn-fonts' ), TN_THEME_VERSION );
		wp_enqueue_script( 'tn-main', get_template_directory_uri() . '/assets/js/main.js', array(), TN_THEME_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
);

add_filter(
	'wp_resource_hints',
	static function ( $urls, $relation ) {
		if ( 'preconnect' === $relation ) {
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		}
		return $urls;
	},
	10,
	2
);
