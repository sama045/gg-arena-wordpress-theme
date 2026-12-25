<?php
/**
 * Search results.
 *
 * @package GGArena
 */
get_header();
?>
<main id="primary" class="site-main section">
	<div class="container">
		<header class="archive-header"><span class="eyebrow"><?php esc_html_e( 'Search GG Arena', 'gg-arena' ); ?></span><h1><?php printf( esc_html__( 'Results for: %s', 'gg-arena' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1><?php get_search_form(); ?></header>
		<div class="post-grid">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'card' ); endwhile; else : ?>
				<p><?php esc_html_e( 'No results found. Try another search.', 'gg-arena' ); ?></p>
			<?php endif; ?>
		</div>
		<div class="pagination"><?php the_posts_pagination(); ?></div>
	</div>
</main>
<?php get_footer(); ?>
