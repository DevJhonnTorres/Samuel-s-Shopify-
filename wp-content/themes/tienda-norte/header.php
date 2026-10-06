<?php
/**
 * Encabezado: barra de anuncio + logo, menú, búsqueda y carrito.
 */

defined( 'ABSPATH' ) || exit;

$announcement = (string) tn_option( 'tn_announcement', 'Envío gratis a toda Colombia · Pagas cuando recibes · Garantía 30 días' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main">Ir al contenido</a>

<?php if ( $announcement ) : ?>
	<div class="tn-announcement"><?php echo esc_html( $announcement ); ?></div>
<?php endif; ?>

<header class="tn-header">
	<div class="tn-container tn-header__inner">
		<?php tn_site_logo(); ?>

		<?php if ( ! tn_is_product() ) : ?>
			<nav class="tn-nav" aria-label="Principal">
				<?php tn_primary_nav(); ?>
			</nav>
		<?php endif; ?>

		<div class="tn-header__actions">
			<?php if ( tn_is_product() ) : ?>
				<?php $wa = tn_theme_whatsapp_url( '¡Hola! Tengo una pregunta sobre ' . get_the_title() ); ?>
				<?php if ( $wa ) : ?>
					<a class="tn-link" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">¿Dudas? WhatsApp</a>
				<?php endif; ?>
			<?php else : ?>
				<a class="tn-header__search" href="<?php echo esc_url( home_url( '/?s=&post_type=product' ) ); ?>">Buscar</a>
				<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
					<a class="tn-btn tn-btn--primary tn-btn--sm" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
						<span>Carrito (<span class="tn-cart-count"><?php echo esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?></span>)</span>
					</a>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</div>
</header>
