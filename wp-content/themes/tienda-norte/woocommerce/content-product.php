<?php
/**
 * Tarjeta de producto en listados.
 *
 * Reemplaza woocommerce/templates/content-product.php.
 *
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( 'tn-card', $product ); ?>>
	<a class="tn-card__link" href="<?php echo esc_url( $product->get_permalink() ); ?>">
		<div class="tn-card__media">
			<?php echo tn_product_image( $product, 'woocommerce_thumbnail', 'tn-card__img' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( ! $product->is_in_stock() ) : ?>
				<span class="tn-card__badge">Agotado</span>
			<?php elseif ( $product->is_on_sale() && function_exists( 'tn_discount_percent' ) && tn_discount_percent( $product ) ) : ?>
				<span class="tn-card__badge tn-card__badge--sale">-<?php echo esc_html( tn_discount_percent( $product ) ); ?> %</span>
			<?php endif; ?>
		</div>
		<div class="tn-card__body">
			<?php $eyebrow = tn_product_eyebrow( $product ); ?>
			<?php if ( $eyebrow ) : ?>
				<p class="tn-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<h3 class="tn-card__title"><?php echo esc_html( $product->get_name() ); ?></h3>
			<?php tn_price_block( $product, 'sm' ); ?>
			<p class="tn-card__cod">✓ Pago contra entrega</p>
		</div>
	</a>
</li>
