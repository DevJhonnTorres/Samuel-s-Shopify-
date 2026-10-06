<?php
/**
 * Portada: hero, beneficios, más vendidos y cómo funciona.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$products = function_exists( 'wc_get_products' )
	? wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => 4,
			'featured' => true,
		)
	)
	: array();

if ( function_exists( 'wc_get_products' ) && count( $products ) < 4 ) {
	$products = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => 4,
			'orderby' => 'popularity',
		)
	);
}

$hero_product = $products[0] ?? null;
$shop_url     = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$meta         = array_filter( array_map( 'trim', explode( '·', tn_mod( 'tn_hero_meta' ) ) ) );
?>
<main id="main" class="tn-main">

	<section class="tn-hero">
		<div class="tn-container tn-hero__inner">
			<div class="tn-hero__text">
				<p class="tn-eyebrow"><?php echo esc_html( tn_mod( 'tn_hero_eyebrow' ) ); ?></p>
				<h1 class="tn-h1"><?php echo esc_html( tn_mod( 'tn_hero_title' ) ); ?></h1>
				<p class="tn-lead"><?php echo esc_html( tn_mod( 'tn_hero_text' ) ); ?></p>
				<div class="tn-actions">
					<a class="tn-btn tn-btn--primary" href="<?php echo esc_url( $shop_url ); ?>">Ver productos</a>
					<a class="tn-btn tn-btn--secondary" href="#como-funciona">¿Cómo funciona?</a>
				</div>
				<?php if ( $meta ) : ?>
					<ul class="tn-hero__meta">
						<?php foreach ( $meta as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="tn-hero__visual">
				<?php
				if ( $hero_product ) {
					echo tn_product_image( $hero_product, 'woocommerce_single', 'tn-hero__img' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML de wp_get_attachment_image o marcador escapado.
				} else {
					echo '<span class="tn-placeholder tn-hero__img">Foto producto destacado</span>';
				}
				?>
				<?php if ( $hero_product ) : ?>
					<div class="tn-order-card" aria-hidden="true">
						<p class="tn-eyebrow">Ejemplo de pedido · Cali</p>
						<p class="tn-order-card__title"><?php echo esc_html( $hero_product->get_name() ); ?></p>
						<p class="tn-order-card__status"><span class="tn-dot"></span>En camino · llega mañana</p>
						<p class="tn-muted tn-small">Pagas <?php echo wp_kses_post( wc_price( $hero_product->get_price() ) ); ?> al recibir</p>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/benefits' ); ?>

	<?php if ( $products ) : ?>
		<section class="tn-section">
			<div class="tn-container">
				<div class="tn-section__head">
					<div>
						<p class="tn-eyebrow">Lo más vendido</p>
						<h2 class="tn-h2">Los favoritos de la tienda</h2>
					</div>
					<a class="tn-link" href="<?php echo esc_url( $shop_url ); ?>">Ver todo →</a>
				</div>
				<ul class="products tn-grid">
					<?php
					foreach ( $products as $product ) {
						$GLOBALS['product'] = $product; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Requerido por la plantilla de tarjeta de WooCommerce.
						$post_object        = get_post( $product->get_id() );
						setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found
						wc_get_template_part( 'content', 'product' );
					}
					wp_reset_postdata();
					?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<section id="como-funciona" class="tn-section tn-section--paper">
		<div class="tn-container tn-how">
			<div class="tn-how__steps">
				<p class="tn-eyebrow">Cómo funciona</p>
				<h2 class="tn-h2">Pides hoy. Te llamamos. Pagas al recibir.</h2>
				<ol class="tn-steps">
					<li><span class="tn-steps__num">1</span><div><p class="tn-steps__title">Haz tu pedido</p><p class="tn-muted">Elige el producto y deja tu dirección. No pedimos tarjeta.</p></div></li>
					<li><span class="tn-steps__num">2</span><div><p class="tn-steps__title">Confirmamos por WhatsApp</p><p class="tn-muted">Te escribimos para confirmar datos y hora de entrega.</p></div></li>
					<li><span class="tn-steps__num">3</span><div><p class="tn-steps__title">Recibe y paga</p><p class="tn-muted">La transportadora te entrega y pagas en efectivo.</p></div></li>
				</ol>
			</div>
			<div class="tn-terminal" aria-hidden="true">
				<p class="tn-terminal__dim"># Así se ve el seguimiento de tu pedido</p>
				<p class="tn-terminal__ok">✓ 09:12  Pedido recibido</p>
				<p class="tn-terminal__ok">✓ 09:40  Confirmado por WhatsApp</p>
				<p class="tn-terminal__ok">✓ 14:05  Despachado desde bodega Bogotá</p>
				<p class="tn-terminal__hi">→ Mañana  En reparto · Cali</p>
				<p>&nbsp; Total a pagar al recibir: <?php echo $hero_product ? esc_html( wp_strip_all_tags( html_entity_decode( wc_price( $hero_product->get_price() ) ) ) ) : '$89.900'; ?> COP</p>
			</div>
		</div>
	</section>

</main>
<?php
get_footer();
