<?php
/**
 * Hero block — ACF field group registration.
 *
 * Register this file's function via:
 *   require_once MBJ_DIR . '/blocks/hero/fields.php';
 * in inc/blocks.php, or use the ACF UI to create the fields and
 * export them here for version-control portability.
 *
 * The function is hooked to `acf/init` so ACF is fully loaded.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'acf/init', function () {

	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( [
		'key'      => 'group_hero',
		'title'    => 'Hero Fields',
		'fields'   => [
			[
				'key'           => 'field_hero_headline',
				'label'         => 'Headline',
				'name'          => 'hero_headline',
				'type'          => 'text',
				'required'      => 1,
				'placeholder'   => 'Your compelling headline',
			],
			[
				'key'           => 'field_hero_subtext',
				'label'         => 'Subtext',
				'name'          => 'hero_subtext',
				'type'          => 'textarea',
				'rows'          => 3,
				'placeholder'   => 'Supporting copy that adds context.',
			],
			[
				'key'           => 'field_hero_image',
				'label'         => 'Background Image',
				'name'          => 'hero_image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
			],
			[
				'key'   => 'field_hero_cta_label',
				'label' => 'CTA Label',
				'name'  => 'hero_cta_label',
				'type'  => 'text',
			],
			[
				'key'   => 'field_hero_cta_url',
				'label' => 'CTA URL',
				'name'  => 'hero_cta_url',
				'type'  => 'url',
			],
		],
		'location' => [
			[ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/hero' ] ],
		],
		'active'   => true,
	] );
} );
