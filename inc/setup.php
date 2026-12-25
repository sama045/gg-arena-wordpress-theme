<?php
/**
 * Theme setup: supports, image sizes and navigation menus.
 *
 * @package GGArena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function gg_arena_setup() {
	load_theme_textdomain( 'gg-arena', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'gg-arena-card', 640, 420, true );
    add_image_size( 'gg-arena-game-card', 800, 450, true );
	add_image_size( 'gg-arena-hero', 1440, 720, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'gg-arena' ),
			'footer'  => __( 'Footer Menu', 'gg-arena' ),
		)
	);
}
add_action( 'after_setup_theme', 'gg_arena_setup' );

function gg_arena_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'gg_arena_content_width', 1200 );
}
add_action( 'after_setup_theme', 'gg_arena_content_width', 0 );


/* Remove the word "Category:", "Tag:" , "Author:" */
add_filter('get_the_archive_title', function ($title) {
    if (is_category()) {
        $title = single_cat_title('', false);
    } elseif (is_tag()) {
        $title = single_tag_title('', false);
    } elseif (is_author()) {
        $title = '<span class="vcard">' . get_the_author() . '</span>';
    } elseif (is_tax()) { //for custom post types
        $title = sprintf(__('%1$s'), single_term_title('', false));
    } elseif (is_post_type_archive()) {
        $title = post_type_archive_title('', false);
    }
    return $title;
});

function register_game_cpt() {
	register_post_type( 'game', array(
		'labels'       => array( 'name' => 'Games', 'singular_name' => 'Game' ),
		'public'       => true,
		'has_archive'  => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-games',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'rewrite'      => array( 'slug' => 'games' ),
	) );

	register_taxonomy( 'game_genre', 'game', array(
		'labels'       => array( 'name' => 'Genres', 'singular_name' => 'Genre' ),
		'hierarchical' => true, // true = เหมือน category, false = เหมือน tag
		'public'       => true,
		'show_in_rest' => true,
		'show_admin_column' => true,
		'rewrite'      => array( 'slug' => 'genre' ),
	) );

    register_taxonomy( 'game_platform', 'game', array(
		'labels'       => array( 'name' => 'Platform', 'singular_name' => 'Platform' ),
		'hierarchical' => true,
		'public'       => true,
		'show_in_rest' => true,
		'show_admin_column' => true,
		'rewrite'      => array( 'slug' => 'platform' ),
	) );
}
add_action( 'init', 'register_game_cpt' );

function seed_game_genres() {
	register_game_cpt();
	foreach ( array( 'RPG', 'Action', 'FPS' ) as $genre ) {
		if ( ! term_exists( $genre, 'game_genre' ) ) {
			wp_insert_term( $genre, 'game_genre' );
		}
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'seed_game_genres' );