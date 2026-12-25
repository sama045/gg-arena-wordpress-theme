<?php
/**
 * Enqueue front-end assets.
 *
 * @package GGArena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function gg_arena_enqueue_assets() {
	$css_file = GG_ARENA_DIR . '/assets/css/main.css';
	$js_file  = GG_ARENA_DIR . '/assets/js/main.js';

	wp_enqueue_style(
		'gg-arena-main',
		GG_ARENA_URI . '/assets/css/main.css',
		array(),
		file_exists( $css_file ) ? (string) filemtime( $css_file ) : GG_ARENA_VERSION
	);

	wp_enqueue_script(
		'gg-arena-main',
		GG_ARENA_URI . '/assets/js/main.js',
		array(),
		file_exists( $js_file ) ? (string) filemtime( $js_file ) : GG_ARENA_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'gg_arena_enqueue_assets' );
