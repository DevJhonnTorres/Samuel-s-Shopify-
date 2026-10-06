<?php
/**
 * Ajustes del negocio en WooCommerce → Tienda Norte.
 */

defined( 'ABSPATH' ) || exit;

class TN_Settings {

	const PAGE = 'tienda-norte';

	/**
	 * Opciones con su valor por defecto.
	 */
	public static function defaults(): array {
		return array(
			'tn_whatsapp'           => '',
			'tn_return_rate'        => 20,
			'tn_return_cost'        => 15000,
			'tn_default_ship_cost'  => 12000,
			'tn_default_cpa'        => 25000,
			'tn_announcement'       => 'Envío gratis a toda Colombia · Pagas cuando recibes · Garantía 30 días',
			'tn_delivery_days'      => '1–5 días hábiles',
		);
	}

	public static function init(): void {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 60 );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
	}

	public static function get( string $key ) {
		$defaults = self::defaults();
		return get_option( $key, $defaults[ $key ] ?? '' );
	}

	public static function menu(): void {
		add_submenu_page(
			'woocommerce',
			'Tienda Norte',
			'Tienda Norte',
			'manage_woocommerce',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	public static function register(): void {
		$fields = array(
			'tn_whatsapp'          => array( 'WhatsApp de la tienda', 'text', 'Formato internacional sin +. Ej: 573001234567' ),
			'tn_announcement'      => array( 'Texto de la barra superior', 'text', '' ),
			'tn_delivery_days'     => array( 'Tiempo de entrega', 'text', 'Se muestra en la página de producto.' ),
			'tn_return_rate'       => array( '% de devoluciones contra entrega', 'number', 'Pedidos que no se reciben. Se usa para el margen real.' ),
			'tn_return_cost'       => array( 'Costo por devolución (COP)', 'number', 'Flete de ida y vuelta que pagas cuando no reciben.' ),
			'tn_default_ship_cost' => array( 'Costo de envío por defecto (COP)', 'number', 'Si el producto no tiene uno propio.' ),
			'tn_default_cpa'       => array( 'Costo por compra en anuncios por defecto (COP)', 'number', 'Si el producto no tiene uno propio.' ),
		);

		add_settings_section( 'tn_main', '', '__return_false', self::PAGE );

		foreach ( $fields as $key => [ $label, $type, $help ] ) {
			register_setting(
				self::PAGE,
				$key,
				array(
					'type'              => 'number' === $type ? 'number' : 'string',
					'sanitize_callback' => 'number' === $type ? 'absint' : 'sanitize_text_field',
					'default'           => self::defaults()[ $key ],
				)
			);
			add_settings_field(
				$key,
				$label,
				static function () use ( $key, $type, $help ) {
					printf(
						'<input type="%1$s" name="%2$s" id="%2$s" value="%3$s" class="regular-text" />',
						esc_attr( $type ),
						esc_attr( $key ),
						esc_attr( (string) self::get( $key ) )
					);
					if ( $help ) {
						printf( '<p class="description">%s</p>', esc_html( $help ) );
					}
				},
				self::PAGE,
				'tn_main'
			);
		}
	}

	public static function render(): void {
		?>
		<div class="wrap">
			<h1>Tienda Norte</h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( self::PAGE );
				do_settings_sections( self::PAGE );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
