<?php
/**
 * Block registration and allowed-blocks enforcement.
 *
 * ACF blocks are auto-discovered from /blocks/./block.json
 * Add any core structural blocks you genuinely need to ALLOWED_CORE_BLOCKS.
 */

defined( 'ABSPATH' ) || exit;

// Load per-block ACF field definitions.
foreach ( glob( MBJ_DIR . '/blocks/*/fields.php' ) as $fields_file ) {
	require_once $fields_file;
}

/**
 * Register a custom block category for MadeByJack blocks.
 */
add_filter( 'block_categories_all', function ( $categories ) {
	return array_merge(
		[
			[
				'slug'  => 'mbj-blocks',
				'title' => 'MadeByJack',
				'icon'  => null,
			],
		],
		$categories
	);
} );

/**
 * Core blocks permitted alongside custom ACF blocks.
 * Keep this list as short as possible.
 */
const MBJ_ALLOWED_CORE_BLOCKS = [
	'core/post-content',   // Required inside page/single templates.
	'core/template-part',  // Required for header/footer template parts.
	'core/group',          // Layout wrapper used inside templates.
];

/**
 * Register all ACF blocks discovered in /blocks/.
 */
add_action( 'init', function () {

	if ( ! function_exists( 'acf_register_block_type' ) ) {
		return;
	}

	$block_dirs = glob( MBJ_DIR . '/blocks/*/block.json' );

	if ( empty( $block_dirs ) ) {
		return;
	}

	foreach ( $block_dirs as $block_json ) {
		register_block_type( dirname( $block_json ) );
	}
} );

/**
 * Restrict the block inserter to ACF blocks + allowed core blocks.
 *
 * @param bool|array $allowed_blocks
 * @param WP_Block_Editor_Context $context
 * @return array
 */
add_filter( 'allowed_block_types_all', function ( $allowed_blocks, $context ) {

	// Collect every registered ACF block.
	$acf_blocks = array_keys(
		array_filter(
			WP_Block_Type_Registry::get_instance()->get_all_registered(),
			fn( $block ) => str_starts_with( $block->name, 'acf/' )
		)
	);

	return array_merge( MBJ_ALLOWED_CORE_BLOCKS, $acf_blocks );

}, 10, 2 );
