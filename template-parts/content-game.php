<?php
/**
 * Game card.
 *
 * @package GGArena
 */

$genres = wp_get_post_terms( get_the_ID(), 'game_genre', array(
	'orderby' => 'name',
	'order'   => 'ASC',
	'number'  => 3,
) );

$platforms = wp_get_post_terms( get_the_ID(), 'game_platform', array( 
	'orderby' => 'name',
	'order'   => 'ASC',
	'number'  => 3, 
	));
?>

<article <?php post_class( 'game-card' ); ?>>
	<a class="" href="<?php the_permalink(); ?>">
		<?php gg_arena_game_thumbnail(); ?>
	</a>
	<div class="game-card__body">		
		<h3 class="game-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<div class="game-card__meta"><?php gg_arena_post_category(); ?>
		<?php 
			if ( $genres && ! is_wp_error( $genres ) ) {
			echo '<p class="game-genres">' . esc_html( implode( ' · ', wp_list_pluck( $genres, 'name' ) ) ) . '</p>';
			} ?>

		<?php
			if ( $platforms && ! is_wp_error( $platforms ) ) {
				echo '<p class="game-platforms">' . esc_html( implode( ' · ', wp_list_pluck( $platforms, 'name' ) ) ) . '</p>';
			}
			?>
		</div>
	</div>
</article>
