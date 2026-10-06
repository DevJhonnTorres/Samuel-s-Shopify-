<?php
/**
 * Plugin Name:       Tienda Norte – Core
 * Description:       Lógica del negocio: pedido contra entrega en la página de producto, estado "Por confirmar", confirmación por WhatsApp, campos para Colombia y margen real por producto.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Requires Plugins:  woocommerce
 * Text Domain:       tienda-norte
 */

defined( 'ABSPATH' ) || exit;

define( 'TN_CORE_VERSION', '0.1.0' );
define( 'TN_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'TN_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once TN_CORE_DIR . 'includes/helpers.php';
require_once TN_CORE_DIR . 'includes/class-settings.php';
require_once TN_CORE_DIR . 'includes/class-order-status.php';
require_once TN_CORE_DIR . 'includes/class-product-fields.php';
require_once TN_CORE_DIR . 'includes/class-margin.php';
require_once TN_CORE_DIR . 'includes/class-cod-order.php';
require_once TN_CORE_DIR . 'includes/class-whatsapp.php';
require_once TN_CORE_DIR . 'includes/class-checkout-co.php';

add_action(
	'plugins_loaded',
	static function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action(
				'admin_notices',
				static function () {
					echo '<div class="notice notice-error"><p>Tienda Norte – Core necesita WooCommerce activo.</p></div>';
				}
			);
			return;
		}

		TN_Settings::init();
		TN_Order_Status::init();
		TN_Product_Fields::init();
		TN_Margin::init();
		TN_COD_Order::init();
		TN_WhatsApp::init();
		TN_Checkout_CO::init();
	}
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once TN_CORE_DIR . 'includes/class-cli.php';
	WP_CLI::add_command( 'tienda-norte', 'TN_CLI' );
}
