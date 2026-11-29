<?php
/**
 * Pixelcraft Theme functions and definitions.
 *
 * @package Pixelcraft
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PIXELCRAFT_VERSION', '1.0.0' );

/**
 * Theme setup: supports and menus.
 */
function pixelcraft_setup() {
	load_theme_textdomain( 'pixelcraft', get_template_directory() . '/languages' );

	// Let WordPress manage the <title> tag.
	add_theme_support( 'title-tag' );

	// Featured images.
	add_theme_support( 'post-thumbnails' );
	add_image_size( 'pixelcraft-card', 800, 600, true );
    add_image_size( 'pixelcraft-card-sm', 400, 300, true );
    add_image_size( 'pixelcraft-card-lg', 1200, 900, true );

	// RSS feed links in <head>.
	add_theme_support( 'automatic-feed-links' );

	// HTML5 markup.
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	// Logo from Appearance > Customize.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Extra niceties.
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	// Menus.
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'pixelcraft' ),
			'footer'  => __( 'Footer Menu', 'pixelcraft' ),
		)
	);
}
add_action( 'after_setup_theme', 'pixelcraft_setup' );

/**
 * Content width for embeds.
 */
function pixelcraft_content_width() {
	$GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'pixelcraft_content_width', 0 );

/**
 * Enqueue styles and scripts.
 */
function pixelcraft_enqueue_assets() {
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();

	// Main stylesheet (style.css in the theme root).
	wp_enqueue_style(
		'pixelcraft-style',
		get_stylesheet_uri(),
		array(),
		filemtime( $theme_dir . '/style.css' )
	);

	// Main script, loaded in the footer with defer.
	wp_enqueue_script(
		'pixelcraft-main',
		$theme_uri . '/assets/js/main.js',
		array(),
		filemtime( $theme_dir . '/assets/js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'pixelcraft_enqueue_assets' );

/**
 * Elementor compatibility: allow Elementor to take over theme areas
 * (we only use the free version, so no theme builder locations needed).
 */
function pixelcraft_elementor_support() {
	add_theme_support( 'elementor' );
}
add_action( 'after_setup_theme', 'pixelcraft_elementor_support' );

/**
 * Custom post types, taxonomies and fields.
 */
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/meta-boxes.php';

/**
 * Breadcrumbs for project views (theme-level, no plugin needed).
 */
function pixelcraft_breadcrumbs() {
	$items   = array();
	$items[] = array( __( 'Home', 'pixelcraft' ), home_url( '/' ) );

	if ( is_singular( 'project' ) ) {
		$items[] = array( __( 'Projects', 'pixelcraft' ), get_post_type_archive_link( 'project' ) );
		$items[] = array( get_the_title(), '' );
	} elseif ( is_tax( 'project-type' ) ) {
		$items[] = array( __( 'Projects', 'pixelcraft' ), get_post_type_archive_link( 'project' ) );
		$items[] = array( single_term_title( '', false ), '' );
	} elseif ( is_post_type_archive( 'project' ) ) {
		$items[] = array( __( 'Projects', 'pixelcraft' ), '' );
	} else {
		return;
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'pixelcraft' ) . '"><ol>';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $item ) {
		if ( $i === $last || '' === $item[1] ) {
			echo '<li aria-current="page">' . esc_html( $item[0] ) . '</li>';
		} else {
			echo '<li><a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a></li>';
		}
	}
	echo '</ol></nav>';
}

/**
 * JSON-LD structured data (CreativeWork) on single project pages.
 */
function pixelcraft_project_jsonld() {
	if ( ! is_singular( 'project' ) ) {
		return;
	}

	$id    = get_the_ID();
	$terms = get_the_terms( $id, 'project-type' );
	$data  = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'CreativeWork',
		'name'          => get_the_title( $id ),
		'description'   => wp_strip_all_tags( get_the_excerpt( $id ) ),
		'url'           => get_permalink( $id ),
		'datePublished' => get_the_date( 'c', $id ),
		'dateModified'  => get_the_modified_date( 'c', $id ),
		'author'        => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( has_post_thumbnail( $id ) ) {
		$data['image'] = get_the_post_thumbnail_url( $id, 'large' );
	}
	if ( $terms && ! is_wp_error( $terms ) ) {
		$data['genre'] = wp_list_pluck( $terms, 'name' );
	}

	$project_url = get_post_meta( $id, 'project_url', true );
	if ( $project_url ) {
		$data['sameAs'] = esc_url_raw( $project_url );
	}
	$client = get_post_meta( $id, 'client_name', true );
	if ( $client ) {
		$data['sponsor'] = array(
			'@type' => 'Organization',
			'name'  => $client,
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'pixelcraft_project_jsonld' );