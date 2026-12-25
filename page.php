<?php
/**
 * Standard page template.
 *
 * @package GGArena
 */
get_header();
?>
<main id="primary" class="site-main section">
	<div class="container container--narrow">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'page-entry' ); ?>>
				<header class="page-entry__header"><h1><?php the_title(); ?></h1></header>
				<?php if ( has_post_thumbnail() ) : ?><div class="single-article__featured"><?php the_post_thumbnail( 'gg-arena-hero' ); ?></div><?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php get_footer(); ?>
