<?php
/**
 * Pie de página: llamado a WhatsApp + columnas.
 */

defined( 'ABSPATH' ) || exit;

$wa = tn_theme_whatsapp_url( '¡Hola! Quiero asesoría antes de comprar.' );
?>

<?php if ( $wa && ! tn_is_product() && ! tn_is_checkout() ) : ?>
	<section class="tn-cta">
		<div class="tn-container tn-cta__inner">
			<div>
				<p class="tn-eyebrow tn-eyebrow--light">¿Dudas antes de comprar?</p>
				<h2 class="tn-h2 tn-h2--light">Escríbenos y te asesoramos en minutos.</h2>
			</div>
			<a class="tn-btn tn-btn--light" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
		</div>
	</section>
<?php endif; ?>

<footer class="tn-footer">
	<div class="tn-container tn-footer__inner">
		<div class="tn-footer__brand">
			<p class="tn-footer__name"><?php bloginfo( 'name' ); ?></p>
			<p class="tn-muted"><?php echo esc_html( get_bloginfo( 'description' ) ?: 'Productos útiles con pago contra entrega en toda Colombia.' ); ?></p>
		</div>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="tn-footer__col" aria-label="Pie de página">
				<p class="tn-eyebrow">Ayuda</p>
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) ); ?>
			</nav>
		<?php endif; ?>

		<div class="tn-footer__col">
			<p class="tn-eyebrow">Compra segura</p>
			<ul>
				<li>Pago contra entrega</li>
				<li>Envío en <?php echo esc_html( (string) tn_option( 'tn_delivery_days', '1–5 días hábiles' ) ); ?></li>
				<li>Garantía de 30 días</li>
			</ul>
		</div>
	</div>
	<div class="tn-container tn-footer__legal">
		<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
		<?php if ( get_privacy_policy_url() ) : ?>
			<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Política de datos</a>
		<?php endif; ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
