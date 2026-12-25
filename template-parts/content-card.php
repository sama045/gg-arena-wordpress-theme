<?php
/**
 * Reusable post card.
 *
 * @package GGArena
 */
?>
<article <?php post_class( 'post-card' ); ?>>
	<a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php gg_arena_post_thumbnail(); ?>
	</a>
	<div class="post-card__body">
		<div class="post-card__meta"><?php gg_arena_post_category(); ?><?php gg_arena_posted_on(); ?></div>
		<h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
		<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'gg-arena' ); ?> <span aria-hidden="true">→</span></a>
	</div>
</article>
