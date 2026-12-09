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
 * Use minified assets in production, source files when WP_DEBUG is on.
 */
function pixelcraft_asset_path( $source, $minified ) {
	$use_min = ! ( defined( 'WP_DEBUG' ) && WP_DEBUG )
		&& file_exists( get_template_directory() . $minified );

	return $use_min ? $minified : $source;
}

/**
 * Enqueue styles and scripts.
 */
function pixelcraft_enqueue_assets() {
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();

	$css = pixelcraft_asset_path( '/style.css', '/assets/css/style.min.css' );
	$js  = pixelcraft_asset_path( '/assets/js/main.js', '/assets/js/main.min.js' );

	wp_enqueue_style(
		'pixelcraft-style',
		$theme_uri . $css,
		array(),
		filemtime( $theme_dir . $css )
	);

	wp_enqueue_script(
		'pixelcraft-main',
		$theme_uri . $js,
		array(),
		filemtime( $theme_dir . $js ),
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
    if ( function_exists( 'rank_math_the_breadcrumbs' ) ) {
        rank_math_the_breadcrumbs();
        return;
    }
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
	} elseif ( is_page() && ! is_front_page() ) {
        $items[] = array( get_the_title(), '' );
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

	$data = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'CreativeWork',
		'@id'           => get_permalink( $id ) . '#project',
		'isPartOf'      => array(
            '@id' => get_permalink( $id ) . '#webpage',
         ),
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
		$data['image'] = get_the_post_thumbnail_url( $id, 'full' );
	}

	if ( $terms && ! is_wp_error( $terms ) ) {
		$data['genre'] = wp_list_pluck( $terms, 'name' );
	}

	$client = get_post_meta( $id, 'client_name', true );

	if ( $client ) {
		$data['sponsor'] = array(
			'@type' => 'Organization',
			'name'  => $client,
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode(
		$data,
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
	) . '</script>' . "\n";
}
add_action( 'wp_head', 'pixelcraft_project_jsonld' );

/**
 * Project archives: show 9 per page, newest first.
 */
function pixelcraft_project_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'project' ) || $query->is_tax( 'project-type' ) ) {
		$query->set( 'posts_per_page', 9 );
	}
}
add_action( 'pre_get_posts', 'pixelcraft_project_archive_query' );

/**
 * [pixelcraft_projects count="3" type="web"] - project cards for Elementor pages.
 */
function pixelcraft_projects_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'count' => 3,
			'type'  => '',
		),
		$atts,
		'pixelcraft_projects'
	);

	$args = array(
		'post_type'      => 'project',
		'posts_per_page' => absint( $atts['count'] ),
		'no_found_rows'  => true,
	);

	if ( $atts['type'] ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'project-type',
				'field'    => 'slug',
				'terms'    => sanitize_title( $atts['type'] ),
			),
		);
	}

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return '';
	}

	ob_start();
	echo '<div class="project-grid">';
	while ( $query->have_posts() ) {
		$query->the_post();
		get_template_part( 'template-parts/project-card', null, array( 'heading' => 'h3' ) );
	}
	echo '</div>';
	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode( 'pixelcraft_projects', 'pixelcraft_projects_shortcode' );

/**
 * Rank Math breadcrumb markup: accessible nav with our class.
 */
function pixelcraft_rank_math_breadcrumb_args( $args ) {
	$args['wrap_before'] = '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'pixelcraft' ) . '"><p>';
	$args['wrap_after']  = '</p></nav>';
	return $args;
}
add_filter( 'rank_math/frontend/breadcrumb/args', 'pixelcraft_rank_math_breadcrumb_args' );

/**
 * Restore global Schema entities when page Schema Type is None.
 */
add_filter( 'rank_math/schema/add_global_entities', '__return_true' );

/**
 * Improve accessibility of required Forminator textareas.
 */
function pixelcraft_forminator_accessibility() {
	?>
	<script>
	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll(
			'.forminator-ui textarea.forminator-textarea'
		).forEach(function (field) {
			const label = document.querySelector(
				'label[for="' + field.id + '"]'
			);

			if (label && label.querySelector('.forminator-required')) {
				field.setAttribute('aria-required', 'true');
			}
		});
	});
	</script>
	<?php
}
add_action( 'wp_footer', 'pixelcraft_forminator_accessibility', 20 );

/**
 * Custom server-side validation for the Pixelcraft contact form.
 *
 * Name: letters, spaces, apostrophes and hyphens only.
 * Message: at least 20 characters.
 */
function pixelcraft_forminator_custom_validation(
	$submit_errors,
	$form_id,
	$field_data_array
) {
	// Only validate the Pixelcraft contact form.
	if ( 274 !== (int) $form_id ) {
		return $submit_errors;
	}

	foreach ( $field_data_array as $field ) {
		$field_name  = $field['name'] ?? '';
		$field_value = $field['value'] ?? '';

		if ( ! is_string( $field_value ) ) {
			continue;
		}

		$value = trim( $field_value );

		// Validate Name.
		if ( 'name-1' === $field_name && '' !== $value ) {
			if ( ! preg_match(
				"/^[\p{L}\p{M}]+(?:[ '\x{2019}-][\p{L}\p{M}]+)*$/u",
				$value
			) ) {
				$submit_errors[]['name-1'] =
					'Please enter a valid name using letters only.';
			}
		}

		// Validate Message.
		if ( 'textarea-1' === $field_name && '' !== $value ) {
			$length = function_exists( 'mb_strlen' )
				? mb_strlen( $value, 'UTF-8' )
				: strlen( $value );

			if ( $length < 20 ) {
				$submit_errors[]['textarea-1'] =
					'Please enter a message containing at least 20 characters.';
			}
		}
	}

	return $submit_errors;
}
add_filter(
	'forminator_custom_form_submit_errors',
	'pixelcraft_forminator_custom_validation',
	10,
	3
);