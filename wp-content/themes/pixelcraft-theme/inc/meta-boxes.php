<?php
/**
 * Custom fields for the "project" post type.
 *
 * @package Pixelcraft
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions: key => label, type, help text.
 */
function pixelcraft_project_fields() {
	return array(
		'project_url' => array(
			'label' => __( 'Live site URL', 'pixelcraft' ),
			'type'  => 'url',
		),
		'repo_url' => array(
			'label' => __( 'Repository URL (GitHub, optional)', 'pixelcraft' ),
			'type'  => 'url',
		),
		'client_name' => array(
			'label' => __( 'Client name (optional)', 'pixelcraft' ),
			'type'  => 'text',
		),
		'project_features' => array(
			'label' => __( 'Key features (one per line)', 'pixelcraft' ),
			'type'  => 'textarea',
		),
		'project_tech' => array(
			'label' => __( 'Tech stack (comma separated)', 'pixelcraft' ),
			'type'  => 'text',
		),
	);
}

function pixelcraft_sanitize_field( $value, $type ) {
	switch ( $type ) {
		case 'url':
			return esc_url_raw( $value );
		case 'textarea':
			return sanitize_textarea_field( $value );
		default:
			return sanitize_text_field( $value );
	}
}

/**
 * Register meta so it is available in REST and sanitized.
 */
function pixelcraft_register_project_meta() {
	foreach ( pixelcraft_project_fields() as $key => $field ) {
		$type = $field['type'];
		register_post_meta(
			'project',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => function ( $value ) use ( $type ) {
					return pixelcraft_sanitize_field( $value, $type );
				},
				'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
                	return current_user_can( 'edit_post', $post_id );
                },
			)
		);
	}
}
add_action( 'init', 'pixelcraft_register_project_meta' );

function pixelcraft_add_project_meta_box() {
	add_meta_box(
		'pixelcraft_project_details',
		__( 'Project Details', 'pixelcraft' ),
		'pixelcraft_render_project_meta_box',
		'project',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'pixelcraft_add_project_meta_box' );

function pixelcraft_render_project_meta_box( $post ) {
	wp_nonce_field( 'pixelcraft_save_project', 'pixelcraft_project_nonce' );

	foreach ( pixelcraft_project_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<p><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $field['label'] ) . '</strong></label><br>';

		if ( 'textarea' === $field['type'] ) {
			echo '<textarea class="widefat" rows="5" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			$input_type = 'url' === $field['type'] ? 'url' : 'text';
			echo '<input class="widefat" type="' . esc_attr( $input_type ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '</p>';
	}
}

function pixelcraft_save_project_meta( $post_id ) {
	if ( ! isset( $_POST['pixelcraft_project_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pixelcraft_project_nonce'] ) ), 'pixelcraft_save_project' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
    if ( 'project' !== get_post_type( $post_id ) ) {
    	return;
    }
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( pixelcraft_project_fields() as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$value = pixelcraft_sanitize_field( wp_unslash( $_POST[ $key ] ), $field['type'] );

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_project', 'pixelcraft_save_project_meta' );