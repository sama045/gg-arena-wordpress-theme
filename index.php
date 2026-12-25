<?php
/**
 * Main fallback template.
 *
 * @package GGArena
 */
get_header();
?>
<main id="primary" class="site-main section">
	<div class="container">
		<header class="archive-header"><span class="eyebrow"><?php esc_html_e( 'Explore GG Arena', 'gg-arena' ); ?></span><h1><?php esc_html_e( 'Latest stories', 'gg-arena' ); ?></h1></header>
		<div class="post-grid">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'card' ); endwhile; else : ?>
				<p><?php esc_html_e( 'No posts found.', 'gg-arena' ); ?></p>
			<?php endif; ?>
		</div>
		<div class="pagination"><?php the_posts_pagination(); ?></div>
	</div>
</main>
<?php get_footer(); ?>
