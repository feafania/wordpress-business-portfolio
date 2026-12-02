<?php
/**
 * Custom post type "project" and taxonomy "project-type".
 *
 * @package Pixelcraft
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function pixelcraft_register_project_cpt() {
	register_post_type(
		'project',
		array(
			'labels'        => array(
				'name'               => __( 'Projects', 'pixelcraft' ),
				'singular_name'      => __( 'Project', 'pixelcraft' ),
				'add_new_item'       => __( 'Add New Project', 'pixelcraft' ),
				'edit_item'          => __( 'Edit Project', 'pixelcraft' ),
				'new_item'           => __( 'New Project', 'pixelcraft' ),
				'view_item'          => __( 'View Project', 'pixelcraft' ),
				'search_items'       => __( 'Search Projects', 'pixelcraft' ),
				'not_found'          => __( 'No projects found', 'pixelcraft' ),
				'not_found_in_trash' => __( 'No projects found in Trash', 'pixelcraft' ),
				'all_items'          => __( 'All Projects', 'pixelcraft' ),
				'menu_name'          => __( 'Projects', 'pixelcraft' ),
			),
			'public'        => true,
			'publicly_queryable' => true,
			'has_archive'   => 'projects',
			'rewrite'       => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-portfolio',
			'menu_position' => 5,
			'show_in_rest'  => true,
			'query_var'     => true,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		)
	);

	register_taxonomy(
		'project-type',
		'project',
		array(
			'labels'            => array(
				'name'          => __( 'Project Types', 'pixelcraft' ),
				'singular_name' => __( 'Project Type', 'pixelcraft' ),
				'add_new_item'  => __( 'Add New Project Type', 'pixelcraft' ),
				'all_items'     => __( 'All Project Types', 'pixelcraft' ),
				'menu_name'     => __( 'Project Types', 'pixelcraft' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
            'query_var'         => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'project-type',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'pixelcraft_register_project_cpt' );

/**
 * Create default terms once (Web, App, E-commerce).
 */
function pixelcraft_create_default_terms() {
	if ( get_option( 'pixelcraft_terms_created' ) ) {
		return;
	}

	$terms = array( 'Web', 'App', 'E-commerce' );
	foreach ( $terms as $term ) {
		if ( ! term_exists( $term, 'project-type' ) ) {
			wp_insert_term( $term, 'project-type' );
		}
	}

	update_option( 'pixelcraft_terms_created', 1 );
}
add_action( 'init', 'pixelcraft_create_default_terms', 20 );