<?php
/**
 * GG Arena theme bootstrap.
 *
 * @package GGArena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GG_ARENA_VERSION', '1.0.0' );
define( 'GG_ARENA_DIR', get_template_directory() );
define( 'GG_ARENA_URI', get_template_directory_uri() );

require_once GG_ARENA_DIR . '/inc/setup.php';
require_once GG_ARENA_DIR . '/inc/enqueue.php';
require_once GG_ARENA_DIR . '/inc/template-tags.php';
