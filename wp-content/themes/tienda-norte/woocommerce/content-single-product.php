<?php
/**
 * Landing de producto para tráfico de anuncios: galería, precio, pedido contra
 * entrega en la misma página, beneficios, detalles, reseñas, preguntas y barra fija en móvil.
 *
 * Reemplaza woocommerce/templates/content-single-product.php.
 *
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

$gallery_ids = array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) );
$key_points  = class_exists( 'TN_Product_Fields' ) ? TN_Product_Fields::key_points( $product ) : array();
$has_cod     = (bool) has_action( 'tn_cod_form' );
$review_count = $product->get_review_count();
$eyebrow     = tn_product_eyebrow( $product );
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'tn-product', $product ); ?>>

	<section class="tn-container tn-product__top">
		<div class="tn-gallery" data-tn-gallery>
			<div class="tn-gallery__main">
				<?php
				if ( $gallery_ids ) {
					echo wp_get_attachment_image( $gallery_ids[0], 'woocommerce_single', false, array( 'class' => 'tn-gallery__img', 'data-tn-gallery-main' => '' ) );
				} else {
					echo '<span class="tn-placeholder tn-gallery__img">Foto principal del producto</span>';
				}
				?>
			</div>
			<?php if ( count( $gallery_ids ) > 1 ) : ?>
				<div class="tn-gallery__thumbs">
					<?php foreach ( $gallery_ids as $i => $id ) : ?>
						<?php $full = wp_get_attachment_image_src( $id, 'woocommerce_single' ); ?>
						<button type="button" class="tn-gallery__thumb<?php echo 0 === $i ? ' is-active' : ''; ?>" data-src="<?php echo esc_url( $full ? $full[0] : '' ); ?>" aria-label="Ver imagen <?php echo esc_attr( $i + 1 ); ?>">
							<?php echo wp_get_attachment_image( $id, 'woocommerce_gallery_thumbnail' ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="tn-product__info">
			<?php if ( $eyebrow ) : ?>
				<p class="tn-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<h1 class="tn-h1 tn-h1--product"><?php the_title(); ?></h1>

			<?php if ( $review_count ) : ?>
				<a class="tn-rating" href="#resenas">
					<span class="tn-rating__stars" aria-hidden="true"><?php echo esc_html( str_repeat( '★', (int) round( $product->get_average_rating() ) ) ); ?></span>
					<?php echo esc_html( number_format_i18n( (float) $product->get_average_rating(), 1 ) . ' · ' . sprintf( _n( '%s reseña', '%s reseñas', $review_count, 'tienda-norte' ), number_format_i18n( $review_count ) ) ); ?>
				</a>
			<?php endif; ?>

			<?php tn_price_block( $product, 'lg' ); ?>

			<?php if ( $product->get_short_description() ) : ?>
				<div class="tn-lead tn-lead--sm"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?></div>
			<?php endif; ?>

			<?php if ( $key_points ) : ?>
				<ul class="tn-points">
					<?php foreach ( $key_points as $point ) : ?>
						<li><?php echo esc_html( $point ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php
			if ( $has_cod ) {
				do_action( 'tn_cod_form', $product );
			} else {
				woocommerce_template_single_add_to_cart();
			}
			?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/benefits' ); ?>

	<?php if ( get_the_content() ) : ?>
		<section class="tn-section">
			<div class="tn-container tn-details">
				<p class="tn-eyebrow">Detalles</p>
				<div class="tn-prose tn-prose--product"><?php the_content(); ?></div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $review_count ) : ?>
		<section id="resenas" class="tn-section tn-section--paper">
			<div class="tn-container">
				<p class="tn-eyebrow">Reseñas verificadas</p>
				<h2 class="tn-h2">Lo que dicen quienes ya lo tienen</h2>
				<div class="tn-reviews"><?php comments_template(); ?></div>
			</div>
		</section>
	<?php endif; ?>

	<section class="tn-section">
		<div class="tn-container tn-faq">
			<div>
				<p class="tn-eyebrow">Preguntas frecuentes</p>
				<h2 class="tn-h2">Antes de pedir</h2>
			</div>
			<div class="tn-faq__list">
				<?php foreach ( tn_faq() as [ $question, $answer ] ) : ?>
					<details class="tn-faq__item">
						<summary><?php echo esc_html( $question ); ?></summary>
						<p class="tn-muted"><?php echo esc_html( $answer ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php if ( $product->is_in_stock() ) : ?>
		<section class="tn-cta">
			<div class="tn-container tn-cta__inner">
				<div>
					<p class="tn-eyebrow tn-eyebrow--light"><?php echo $product->is_on_sale() ? 'Oferta por tiempo limitado' : 'Envío gratis a toda Colombia'; ?></p>
					<p class="tn-h2 tn-h2--light"><?php echo wp_kses_post( wc_price( $product->get_price() ) ); ?> · Pagas al recibir</p>
				</div>
				<a class="tn-btn tn-btn--light" href="<?php echo $has_cod ? '#pedido' : '#main'; ?>">Pedir ahora</a>
			</div>
		</section>

		<div class="tn-buybar" data-tn-buybar>
			<div class="tn-buybar__price">
				<strong><?php echo wp_kses_post( wc_price( $product->get_price() ) ); ?></strong>
				<span class="tn-buybar__note">Pagas al recibir</span>
			</div>
			<a class="tn-btn tn-btn--primary" href="<?php echo $has_cod ? '#pedido' : '#main'; ?>">Pedir ahora</a>
		</div>
	<?php endif; ?>
</div>

<?php
if ( WC()->structured_data ) {
	WC()->structured_data->generate_product_data();
}
do_action( 'woocommerce_after_single_product' );
