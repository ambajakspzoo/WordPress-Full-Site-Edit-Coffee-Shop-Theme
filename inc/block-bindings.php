<?php
/**
 * Block bindings for Brew & Bean.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register block binding sources.
 */
function brew_bean_register_block_bindings() {
	register_block_bindings_source(
		'brew-bean/post-title',
		array(
			'label'              => __( 'Page title', 'brew-bean' ),
			'get_value_callback' => function () {
				return get_the_title();
			},
			'uses_context'       => array( 'postId', 'postType' ),
		)
	);

	register_block_bindings_source(
		'brew-bean/post-excerpt',
		array(
			'label'              => __( 'Page excerpt', 'brew-bean' ),
			'get_value_callback' => function () {
				$post = get_post();
				if ( ! $post ) {
					return '';
				}
				return has_excerpt( $post ) ? get_the_excerpt( $post ) : '';
			},
			'uses_context'       => array( 'postId', 'postType' ),
		)
	);
}
add_action( 'init', 'brew_bean_register_block_bindings' );
