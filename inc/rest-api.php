<?php
/**
 * REST API extensions for Brew & Bean.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Expose custom fields in REST responses.
 */
function brew_bean_register_rest_fields() {
	register_rest_field(
		'bb_menu_item',
		'bb_price',
		array(
			'get_callback' => function ( $post ) {
				return get_post_meta( $post['id'], 'bb_price', true );
			},
			'schema'       => array(
				'type'    => 'string',
				'context' => array( 'view', 'edit' ),
			),
		)
	);

	register_rest_field(
		'bb_menu_item',
		'featured_image_url',
		array(
			'get_callback' => 'brew_bean_get_rest_featured_image_url',
			'schema'       => array(
				'type'    => 'string',
				'context' => array( 'view', 'edit' ),
			),
		)
	);

	register_rest_field(
		'bb_testimonial',
		'bb_author_role',
		array(
			'get_callback' => function ( $post ) {
				return get_post_meta( $post['id'], 'bb_author_role', true );
			},
			'schema'       => array(
				'type'    => 'string',
				'context' => array( 'view', 'edit' ),
			),
		)
	);

	register_rest_field(
		'bb_testimonial',
		'featured_image_url',
		array(
			'get_callback' => 'brew_bean_get_rest_featured_image_url',
			'schema'       => array(
				'type'    => 'string',
				'context' => array( 'view', 'edit' ),
			),
		)
	);
}
add_action( 'rest_api_init', 'brew_bean_register_rest_fields' );

/**
 * Get featured image URL for REST field.
 *
 * @param array $post Post data.
 * @return string
 */
function brew_bean_get_rest_featured_image_url( $post ) {
	$image_id = get_post_thumbnail_id( $post['id'] );
	if ( ! $image_id ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $image_id, 'medium' );
	return $url ? $url : '';
}

/**
 * Pass REST URL to block frontend scripts.
 */
function brew_bean_block_rest_config() {
	$config = wp_json_encode(
		array(
			'apiUrl' => rest_url(),
		)
	);

	wp_add_inline_script( 'brew-bean-menu-view-script', 'window.brewBeanMenu = ' . $config . ';', 'before' );
	wp_add_inline_script( 'brew-bean-testimonials-view-script', 'window.brewBeanTestimonials = ' . $config . ';', 'before' );
}
add_action( 'enqueue_block_assets', 'brew_bean_block_rest_config', 11 );
