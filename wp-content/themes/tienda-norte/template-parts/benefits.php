<?php
/**
 * Franja de beneficios (pago contra entrega, envío, garantía, soporte).
 *
 * @var array $args { limit?: int }
 */

defined( 'ABSPATH' ) || exit;

$benefits = array_slice( tn_benefits(), 0, $args['limit'] ?? 4 );
?>
<section class="tn-benefits" aria-label="Por qué comprar aquí">
	<div class="tn-container tn-benefits__grid">
		<?php foreach ( $benefits as $i => [ $title, $text ] ) : ?>
			<div class="tn-benefit">
				<span class="tn-benefit__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
				<p class="tn-benefit__title"><?php echo esc_html( $title ); ?></p>
				<p class="tn-benefit__text"><?php echo esc_html( $text ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
