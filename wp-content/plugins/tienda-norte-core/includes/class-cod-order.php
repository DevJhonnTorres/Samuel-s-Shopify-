<?php
/**
 * Pedido contra entrega directo desde la página de producto, sin carrito ni checkout.
 *
 * El formulario crea un pedido de WooCommerce con método "cod" y estado
 * "Por confirmar". El equipo lo confirma por WhatsApp antes de despacharlo.
 */

defined( 'ABSPATH' ) || exit;

class TN_COD_Order {

	const ACTION    = 'tn_cod_order';
	const MAX_QTY   = 5;
	const RATE_MAX  = 5;   // pedidos por IP…
	const RATE_SPAN = 600; // …cada 10 minutos.

	public static function init(): void {
		add_action( 'admin_post_' . self::ACTION, array( __CLASS__, 'handle' ) );
		add_action( 'admin_post_nopriv_' . self::ACTION, array( __CLASS__, 'handle' ) );
		add_action( 'tn_cod_form', array( __CLASS__, 'render_form' ) );
		add_shortcode( 'tn_pedido', array( __CLASS__, 'shortcode' ) );
		add_action( 'woocommerce_thankyou', array( __CLASS__, 'thankyou' ), 5 );
	}

	/**
	 * Mensajes de error que se muestran sobre el formulario.
	 */
	public static function errors(): array {
		return array(
			'nonce'    => 'La sesión expiró. Recarga la página e inténtalo de nuevo.',
			'product'  => 'Este producto no está disponible en este momento.',
			'stock'    => 'No tenemos unidades suficientes. Prueba con una cantidad menor.',
			'name'     => 'Escribe tu nombre completo.',
			'phone'    => 'Escribe un celular colombiano válido (10 dígitos, empieza por 3).',
			'state'    => 'Selecciona tu departamento.',
			'city'     => 'Escribe tu ciudad o municipio.',
			'address'  => 'Escribe la dirección completa de entrega.',
			'variant'  => 'Selecciona una opción del producto.',
			'rate'     => 'Recibimos varios pedidos seguidos desde tu conexión. Escríbenos por WhatsApp y te ayudamos.',
			'generic'  => 'No pudimos crear el pedido. Escríbenos por WhatsApp y lo hacemos contigo.',
		);
	}

	public static function shortcode( $atts ): string {
		$atts    = shortcode_atts( array( 'id' => 0 ), $atts );
		$product = wc_get_product( $atts['id'] ? (int) $atts['id'] : get_the_ID() );
		if ( ! $product ) {
			return '';
		}
		ob_start();
		self::render_form( $product );
		return (string) ob_get_clean();
	}

	public static function render_form( $product ): void {
		if ( ! $product instanceof WC_Product ) {
			return;
		}
		if ( ! $product->is_purchasable() || ! $product->is_in_stock() ) {
			echo '<div class="tn-cod tn-cod--soldout"><p class="tn-cod__title">Agotado por ahora</p>';
			if ( tn_whatsapp_number() ) {
				printf(
					'<a class="tn-btn tn-btn--secondary" href="%s" target="_blank" rel="noopener">Avísame por WhatsApp cuando llegue</a>',
					esc_url( tn_whatsapp_url( 'Hola, quiero saber cuándo llega: ' . $product->get_name() ) )
				);
			}
			echo '</div>';
			return;
		}

		$states     = WC()->countries->get_states( 'CO' );
		$error_code = isset( $_GET['tn_error'] ) ? sanitize_key( wp_unslash( $_GET['tn_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$errors     = self::errors();
		$variations = $product->is_type( 'variable' ) ? $product->get_available_variations( 'objects' ) : array();
		$max_qty    = $product->get_max_purchase_quantity();
		$max_qty    = $max_qty > 0 ? min( self::MAX_QTY, $max_qty ) : self::MAX_QTY;
		$price      = (float) $product->get_price();
		?>
		<form id="pedido" class="tn-cod" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-price="<?php echo esc_attr( $price ); ?>" novalidate>
			<div class="tn-cod__head">
				<p class="tn-cod__title">Pide ahora, paga al recibir</p>
				<span class="tn-cod__badge">Sin tarjeta</span>
			</div>

			<?php if ( $error_code && isset( $errors[ $error_code ] ) ) : ?>
				<p class="tn-cod__error" role="alert"><?php echo esc_html( $errors[ $error_code ] ); ?></p>
			<?php endif; ?>

			<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>" />
			<input type="hidden" name="product_id" value="<?php echo esc_attr( $product->get_id() ); ?>" />
			<?php wp_nonce_field( self::ACTION, 'tn_nonce' ); ?>
			<p class="tn-hp" aria-hidden="true"><label>No llenar <input type="text" name="tn_website" tabindex="-1" autocomplete="off" /></label></p>

			<?php if ( $variations ) : ?>
				<div class="tn-field">
					<label for="tn_variation">Opción</label>
					<select id="tn_variation" name="variation_id" required>
						<option value="">Selecciona…</option>
						<?php foreach ( $variations as $variation ) : ?>
							<option value="<?php echo esc_attr( $variation->get_id() ); ?>" data-price="<?php echo esc_attr( $variation->get_price() ); ?>">
								<?php echo esc_html( wc_get_formatted_variation( $variation, true, false ) . ' — ' . wp_strip_all_tags( wc_price( $variation->get_price() ) ) ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<div class="tn-cod__row">
				<div class="tn-field">
					<label for="tn_name">Nombre completo</label>
					<input id="tn_name" name="name" type="text" autocomplete="name" placeholder="Ej. María Gómez" required minlength="3" />
				</div>
				<div class="tn-field">
					<label for="tn_phone">Celular (WhatsApp)</label>
					<input id="tn_phone" name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" placeholder="300 000 0000" required pattern="^\+?(57)?\s?3[0-9\s]{9,12}$" />
				</div>
			</div>
			<div class="tn-cod__row">
				<div class="tn-field">
					<label for="tn_state">Departamento</label>
					<select id="tn_state" name="state" autocomplete="address-level1" required>
						<option value="">Selecciona…</option>
						<?php foreach ( $states as $code => $label ) : ?>
							<option value="<?php echo esc_attr( $code ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="tn-field">
					<label for="tn_city">Ciudad o municipio</label>
					<input id="tn_city" name="city" type="text" autocomplete="address-level2" placeholder="Cali" required />
				</div>
			</div>
			<div class="tn-field">
				<label for="tn_address">Dirección de entrega</label>
				<input id="tn_address" name="address" type="text" autocomplete="street-address" placeholder="Calle 00 # 00-00, barrio, apto" required minlength="6" />
			</div>
			<div class="tn-cod__row tn-cod__row--qty">
				<div class="tn-field tn-field--qty">
					<label for="tn_qty">Cantidad</label>
					<select id="tn_qty" name="quantity">
						<?php for ( $i = 1; $i <= $max_qty; $i++ ) : ?>
							<option value="<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $i ); ?></option>
						<?php endfor; ?>
					</select>
				</div>
				<p class="tn-cod__total">Envío: <strong>Gratis</strong><br />Total: <strong data-tn-total><?php echo wp_kses_post( wc_price( $price ) ); ?></strong></p>
			</div>

			<button type="submit" class="tn-btn tn-btn--primary tn-btn--block">Pedir y pagar al recibir</button>
			<p class="tn-cod__note">
				Te confirmamos por WhatsApp antes de despachar. Llega en <?php echo esc_html( (string) TN_Settings::get( 'tn_delivery_days' ) ); ?>.
			</p>
		</form>
		<?php
	}

	public static function handle(): void {
		$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$back       = $product_id ? get_permalink( $product_id ) : home_url( '/' );

		$fail = static function ( string $code ) use ( $back ): void {
			wp_safe_redirect( add_query_arg( 'tn_error', $code, $back ) . '#pedido' );
			exit;
		};

		if ( ! isset( $_POST['tn_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['tn_nonce'] ) ), self::ACTION ) ) {
			$fail( 'nonce' );
		}

		// Honeypot: los bots llenan todo. Respondemos como si nada.
		if ( ! empty( $_POST['tn_website'] ) ) {
			wp_safe_redirect( $back );
			exit;
		}

		if ( ! self::within_rate_limit() ) {
			$fail( 'rate' );
		}

		$product = wc_get_product( $product_id );
		if ( ! $product || ! $product->is_purchasable() || 'publish' !== $product->get_status() ) {
			$fail( 'product' );
		}

		if ( $product->is_type( 'variable' ) ) {
			$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
			$variation    = $variation_id ? wc_get_product( $variation_id ) : null;
			if ( ! $variation || $variation->get_parent_id() !== $product->get_id() || ! $variation->is_purchasable() ) {
				$fail( 'variant' );
			}
			$product = $variation;
		}

		$qty = isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 1;
		$qty = max( 1, min( self::MAX_QTY, $qty ) );
		if ( ! $product->is_in_stock() || ! $product->has_enough_stock( $qty ) ) {
			$fail( 'stock' );
		}

		$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$phone   = isset( $_POST['phone'] ) ? tn_normalize_co_mobile( sanitize_text_field( wp_unslash( $_POST['phone'] ) ) ) : '';
		$state   = isset( $_POST['state'] ) ? sanitize_text_field( wp_unslash( $_POST['state'] ) ) : '';
		$city    = isset( $_POST['city'] ) ? sanitize_text_field( wp_unslash( $_POST['city'] ) ) : '';
		$address = isset( $_POST['address'] ) ? sanitize_text_field( wp_unslash( $_POST['address'] ) ) : '';

		if ( mb_strlen( $name ) < 3 ) {
			$fail( 'name' );
		}
		if ( ! $phone ) {
			$fail( 'phone' );
		}
		if ( ! array_key_exists( $state, WC()->countries->get_states( 'CO' ) ) ) {
			$fail( 'state' );
		}
		if ( mb_strlen( $city ) < 2 ) {
			$fail( 'city' );
		}
		if ( mb_strlen( $address ) < 6 ) {
			$fail( 'address' );
		}

		$parts = preg_split( '/\s+/', $name, 2 );

		try {
			$order = wc_create_order( array( 'created_via' => 'tn_cod_form' ) );
			$order->add_product( $product, $qty );

			$address_data = array(
				'first_name' => $parts[0],
				'last_name'  => $parts[1] ?? '',
				'phone'      => $phone,
				'address_1'  => $address,
				'city'       => $city,
				'state'      => $state,
				'country'    => 'CO',
			);
			$order->set_address( $address_data, 'billing' );
			$order->set_address( $address_data, 'shipping' );

			$shipping = new WC_Order_Item_Shipping();
			$shipping->set_method_title( 'Envío gratis · contra entrega' );
			$shipping->set_method_id( 'free_shipping' );
			$shipping->set_total( 0 );
			$order->add_item( $shipping );

			$gateways = WC()->payment_gateways() ? WC()->payment_gateways()->payment_gateways() : array();
			$order->set_payment_method( $gateways['cod'] ?? 'cod' );
			$order->set_customer_ip_address( WC_Geolocation::get_ip_address() );
			$order->set_customer_user_agent( wc_get_user_agent() );
			$order->calculate_totals();
			$order->update_status( 'por-confirmar', 'Pedido contra entrega desde la página de producto. Falta confirmar por WhatsApp.' );

			wc_reduce_stock_levels( $order->get_id() );

			$mailer = WC()->mailer()->get_emails();
			if ( isset( $mailer['WC_Email_New_Order'] ) ) {
				$mailer['WC_Email_New_Order']->trigger( $order->get_id(), $order );
			}

			/**
			 * Pedido contra entrega creado. Punto de enganche para enviar el pedido
			 * a Dropi, a una hoja de cálculo o a un bot de WhatsApp.
			 */
			do_action( 'tn_cod_order_created', $order );
		} catch ( Throwable $e ) {
			wc_get_logger()->error( 'Error creando pedido COD: ' . $e->getMessage(), array( 'source' => 'tienda-norte' ) );
			$fail( 'generic' );
		}

		wp_safe_redirect( $order->get_checkout_order_received_url() );
		exit;
	}

	private static function within_rate_limit(): bool {
		$key   = 'tn_cod_' . md5( WC_Geolocation::get_ip_address() );
		$count = (int) get_transient( $key );
		if ( $count >= self::RATE_MAX ) {
			return false;
		}
		set_transient( $key, $count + 1, self::RATE_SPAN );
		return true;
	}

	public static function thankyou( $order_id ): void {
		$order = wc_get_order( $order_id );
		if ( ! $order || 'tn_cod_form' !== $order->get_created_via() ) {
			return;
		}
		echo '<section class="tn-thanks">';
		echo '<p class="tn-eyebrow">Pedido #' . esc_html( $order->get_order_number() ) . '</p>';
		echo '<h2 class="tn-thanks__title">¡Listo! Te escribiremos por WhatsApp para confirmar.</h2>';
		echo '<p>Pagas ' . wp_kses_post( $order->get_formatted_order_total() ) . ' en efectivo cuando recibas el pedido.</p>';
		if ( tn_whatsapp_number() ) {
			printf(
				'<a class="tn-btn tn-btn--primary" href="%s" target="_blank" rel="noopener">Confirmar ya por WhatsApp</a>',
				esc_url( tn_whatsapp_url( sprintf( 'Hola, hice el pedido #%s y quiero confirmarlo.', $order->get_order_number() ) ) )
			);
		}
		echo '</section>';
	}
}
