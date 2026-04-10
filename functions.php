<?php
/**
 * MadeByJack Theme — functions.php
 *
 * Bootstraps the theme. All heavy lifting lives in /inc/*.
 */

defined( 'ABSPATH' ) || exit;

define( 'MBJ_VERSION', '1.0.0' );
define( 'MBJ_DIR',     get_template_directory() );
define( 'MBJ_URI',     get_template_directory_uri() );

// Core includes.
require_once MBJ_DIR . '/inc/setup.php';
require_once MBJ_DIR . '/inc/assets.php';
require_once MBJ_DIR . '/inc/blocks.php';
require_once MBJ_DIR . '/inc/cleanup.php';

// Auto-load custom post types from /inc/post-types/*.php.
foreach ( glob( MBJ_DIR . '/inc/post-types/*.php' ) as $post_type ) {
	require_once $post_type;
}
