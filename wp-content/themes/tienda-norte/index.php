<?php
/**
 * Plantilla general (blog, búsqueda, archivos).
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="tn-main tn-container tn-page">
	<?php if ( is_search() ) : ?>
		<p class="tn-eyebrow">Búsqueda</p>
		<h1 class="tn-h2">Resultados para “<?php echo esc_html( get_search_query() ); ?>”</h1>
	<?php elseif ( is_archive() ) : ?>
		<h1 class="tn-h2"><?php the_archive_title(); ?></h1>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="tn-posts">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'tn-post' ); ?>>
					<h2 class="tn-post__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="tn-prose"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="tn-muted">No encontramos nada por aquí.</p>
	<?php endif; ?>
</main>
<?php
get_footer();
