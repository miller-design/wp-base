<?php
/**
 * Post type: Project
 *
 * To add a new post type, duplicate this file and replace every instance
 * of "project" / "projects" / "Project" / "Projects" with your new type.
 *
 * Slug reference (keep consistent throughout):
 *   Singular key : project
 *   Plural key   : projects
 *   URL slug     : projects
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {

	register_post_type( 'project', [
		// Labels
		'labels' => [
			'name'               => 'Projects',
			'singular_name'      => 'Project',
			'add_new_item'       => 'Add New Project',
			'edit_item'          => 'Edit Project',
			'view_item'          => 'View Project',
			'view_items'         => 'View Projects',
			'search_items'       => 'Search Projects',
			'not_found'          => 'No projects found.',
			'not_found_in_trash' => 'No projects found in trash.',
			'menu_name'          => 'Projects',
		],
		// Visibility
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => true,
		'show_in_rest'        => true,  // Required for the block editor.
		// URLs
		'rewrite' => [
			'slug'       => 'projects',
			'with_front' => false,
		],
		// Supported editor features
		'supports' => [
			'title',
			'editor',     // Block editor content area.
			'thumbnail',
			'revisions',
		],
		// Admin
		'menu_icon'   => 'dashicons-portfolio',
		'menu_position' => 5,
		'has_archive' => true,
	] );

} );
