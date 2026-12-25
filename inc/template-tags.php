<?php
/**
 * Small reusable template helpers.
 *
 * @package GGArena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function gg_arena_posted_on() {
	$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
	printf(
		'<span class="posted-on">%s</span>',
		wp_kses_post(
			sprintf(
				$time_string,
				esc_attr( get_the_date( DATE_W3C ) ),
				esc_html( get_the_date() )
			)
		)
	);
}

function gg_arena_post_category() {
	$categories = get_the_category();
	if ( empty( $categories ) ) {
		return;
	}

	$category = $categories[0];
	printf(
		'<a class="category-label" href="%1$s">%2$s</a>',
		esc_url( get_category_link( $category->term_id ) ),
		esc_html( $category->name )
	);
}

function gg_arena_post_thumbnail( $size = 'gg-arena-card' ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail(
			$size,
			array(
				'class'   => 'post-card__image',
				'loading' => 'lazy',
			)
		);
	} else {
		printf(
			'<div class="post-card__placeholder" aria-hidden="true"><span>%s</span></div>',
			esc_html__( 'GG ARENA', 'gg-arena' )
		);
	}
}

function gg_arena_game_thumbnail( $size = 'gg-arena-game-card' ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail(
			$size,
			array(
				'class'   => 'game-card__image',
				'loading' => 'lazy',
			)
		);
	} else {
		printf(
			'<div class="game-card__placeholder" aria-hidden="true"><span>%s</span></div>',
			esc_html__( 'GG ARENA', 'gg-arena' )
		);
	}
}
