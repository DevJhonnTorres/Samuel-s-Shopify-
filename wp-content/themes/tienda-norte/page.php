<?php
/**
 * Páginas (carrito, pago, mi cuenta, políticas…).
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="tn-main tn-container tn-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<h1 class="tn-h2 tn-page__title"><?php the_title(); ?></h1>
		<div class="tn-prose"><?php the_content(); ?></div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
