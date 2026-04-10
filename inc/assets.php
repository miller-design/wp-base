<?php
/**
 * Enqueue theme assets.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {

	// Tokens first — global.css declares it as a dependency so WP
	// outputs both <link> tags in order. HTTP/2 loads them in parallel;
	// no @import waterfall.
	wp_enqueue_style(
		'mbj-tokens',
		MBJ_URI . '/assets/css/tokens.css',
		[],
		MBJ_VERSION
	);

	wp_enqueue_style(
		'mbj-global',
		MBJ_URI . '/assets/css/global.css',
		[ 'mbj-tokens' ],
		MBJ_VERSION
	);

	wp_enqueue_script(
		'mbj-global',
		MBJ_URI . '/assets/js/global.js',
		[],
		MBJ_VERSION,
		[ 'strategy' => 'defer', 'in_footer' => true ]
	);
} );

/**
 * Enqueue editor-only assets.
 */
add_action( 'enqueue_block_editor_assets', function () {

	wp_enqueue_style(
		'mbj-tokens',
		MBJ_URI . '/assets/css/tokens.css',
		[],
		MBJ_VERSION
	);

	wp_enqueue_style(
		'mbj-editor',
		MBJ_URI . '/assets/css/editor.css',
		[ 'mbj-tokens' ],
		MBJ_VERSION
	);
} );
