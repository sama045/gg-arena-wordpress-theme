<?php
/**
 * Single post template.
 *
 * @package GGArena
 */
get_header();
?>
<main id="primary" class="site-main section">
	<div class="container container--narrow">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'single-article' ); ?>>
				<header class="single-article__header">
					<div class="post-card__meta"><?php gg_arena_post_category(); ?><?php gg_arena_posted_on(); ?></div>
					<h1><?php the_title(); ?></h1>
					<p class="single-article__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
				</header>
				<?php if ( has_post_thumbnail() ) : ?><div class="single-article__featured"><?php the_post_thumbnail( 'gg-arena-hero' ); ?></div><?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
				<footer class="single-article__footer"><?php the_tags( '<div class="tag-list">', ' ', '</div>' ); ?></footer>
			</article>
			<nav class="post-navigation" aria-label="<?php esc_attr_e( 'Post navigation', 'gg-arena' ); ?>">
				<div><?php previous_post_link( '%link', '← %title' ); ?></div><div><?php next_post_link( '%link', '%title →' ); ?></div>
			</nav>
		<?php endwhile; ?>
	</div>
</main>
<?php get_footer(); ?>
