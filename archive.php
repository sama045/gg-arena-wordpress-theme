<?php
/**
 * Archive template.
 *
 * @package GGArena
 */
get_header();
?>
<main id="primary" class="site-main section">
	<div class="container">
		<header class="archive-header">			
			<span class="eyebrow"> <?php echo 'game' === get_post_type() ? 'Your Next Adventure' : 'Browse stories'; ?></span>
			<?php the_archive_title( '<h1>', '</h1>' ); ?>
			<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
		</header>
		<?php $is_game = is_post_type_archive( 'game' ) || ( is_tax() && 'game' === get_post_type() ); ?>
		<div class="<?php echo $is_game ? 'game-grid' : 'post-grid'; ?>">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); 


			if ( 'game' == get_post_type() ) {

				get_template_part('template-parts/content','game');

			} else {
			
				get_template_part( 'template-parts/content', 'card' ); 

			}
			
			endwhile; else : ?>
				<p><?php esc_html_e( 'Nothing found in this archive.', 'gg-arena' ); ?></p>
			<?php endif; ?>
		</div>
		<div class="pagination"><?php the_posts_pagination(); ?></div>
	</div>
</main>
<?php get_footer(); ?>
