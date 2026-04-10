<?php
/**
 * Strip default WordPress features not needed in this theme.
 */

defined( 'ABSPATH' ) || exit;

// Disable remote block patterns.
add_filter( 'should_load_remote_block_patterns', '__return_false' );

// Remove core block styles — each block ships its own via block.json.
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'global-styles' );
}, 100 );

// Remove generator meta tag.
remove_action( 'wp_head', 'wp_generator' );

// ---------------------------------------------------------------------------
// Disable comments.
// ---------------------------------------------------------------------------

// Strip comment support from every post type.
add_action( 'init', function () {
	foreach ( get_post_types() as $post_type ) {
		remove_post_type_support( $post_type, 'comments' );
		remove_post_type_support( $post_type, 'trackbacks' );
	}
} );

add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open',    '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );

// Remove comments from the admin menu and toolbar.
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit-comments.php' );
} );

add_action( 'admin_bar_menu', function ( $bar ) {
	$bar->remove_node( 'comments' );
}, 999 );

// ---------------------------------------------------------------------------
// Disable the Posts post type.
// ---------------------------------------------------------------------------

// Remove Posts from the admin menu.
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit.php' );
} );

// Redirect any direct access to the Posts list or new post screen.
add_action( 'admin_init', function () {
	global $pagenow;

	$is_posts_screen = in_array( $pagenow, [ 'edit.php', 'post-new.php' ], true )
		&& ( ! isset( $_GET['post_type'] ) || $_GET['post_type'] === 'post' );

	if ( $is_posts_screen ) {
		wp_safe_redirect( admin_url() );
		exit;
	}
} );

// Remove Posts from the frontend and REST API.
add_action( 'init', function () {
	global $wp_post_types;

	if ( isset( $wp_post_types['post'] ) ) {
		$wp_post_types['post']->public            = false;
		$wp_post_types['post']->show_ui           = false;
		$wp_post_types['post']->show_in_menu      = false;
		$wp_post_types['post']->show_in_admin_bar = false;
		$wp_post_types['post']->show_in_nav_menus = false;
		$wp_post_types['post']->show_in_rest      = false;
		$wp_post_types['post']->publicly_queryable = false;
	}
}, 99 );
