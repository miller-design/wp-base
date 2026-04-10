<?php
/**
 * Theme setup.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {

	// Minimum theme support for a block theme.
	add_theme_support( 'block-templates' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );

	// Disable core block patterns.
	remove_theme_support( 'core-block-patterns' );

	load_theme_textdomain( 'madebyjack', MBJ_DIR . '/languages' );
} );
