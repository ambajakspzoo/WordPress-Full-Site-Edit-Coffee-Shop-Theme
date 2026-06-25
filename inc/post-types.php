<?php
/**
 * Custom post types for Brew & Bean.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme custom post types.
 */
function brew_bean_register_post_types() {
	register_post_type(
		'bb_menu_item',
		array(
			'labels'              => array(
				'name'               => __( 'Menu', 'brew-bean' ),
				'singular_name'      => __( 'Menu Item', 'brew-bean' ),
				'add_new'            => __( 'Add Menu Item', 'brew-bean' ),
				'add_new_item'       => __( 'Add New Menu Item', 'brew-bean' ),
				'edit_item'          => __( 'Edit Menu Item', 'brew-bean' ),
				'new_item'           => __( 'New Menu Item', 'brew-bean' ),
				'view_item'          => __( 'View Menu Item', 'brew-bean' ),
				'search_items'       => __( 'Search Menu', 'brew-bean' ),
				'not_found'          => __( 'No menu items found.', 'brew-bean' ),
				'not_found_in_trash' => __( 'No menu items found in Trash.', 'brew-bean' ),
				'all_items'          => __( 'All Menu Items', 'brew-bean' ),
				'menu_name'          => __( 'Menu', 'brew-bean' ),
			),
			'public'              => true,
			'show_in_rest'        => true,
			'has_archive'         => false,
			'menu_icon'           => 'dashicons-food',
			'menu_position'       => 21,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'             => array( 'slug' => 'menu-item' ),
			'exclude_from_search' => true,
		)
	);

	register_post_type(
		'bb_testimonial',
		array(
			'labels'              => array(
				'name'               => __( 'Testimonials', 'brew-bean' ),
				'singular_name'      => __( 'Testimonial', 'brew-bean' ),
				'add_new'            => __( 'Add Testimonial', 'brew-bean' ),
				'add_new_item'       => __( 'Add New Testimonial', 'brew-bean' ),
				'edit_item'          => __( 'Edit Testimonial', 'brew-bean' ),
				'new_item'           => __( 'New Testimonial', 'brew-bean' ),
				'view_item'          => __( 'View Testimonial', 'brew-bean' ),
				'search_items'       => __( 'Search Testimonials', 'brew-bean' ),
				'not_found'          => __( 'No testimonials found.', 'brew-bean' ),
				'not_found_in_trash' => __( 'No testimonials found in Trash.', 'brew-bean' ),
				'all_items'          => __( 'All Testimonials', 'brew-bean' ),
				'menu_name'          => __( 'Testimonials', 'brew-bean' ),
			),
			'public'              => true,
			'show_in_rest'        => true,
			'has_archive'         => false,
			'menu_icon'           => 'dashicons-format-quote',
			'menu_position'       => 22,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'rewrite'             => array( 'slug' => 'testimonial' ),
			'exclude_from_search' => true,
		)
	);
}
add_action( 'init', 'brew_bean_register_post_types' );
