<?php
/**
 * Custom taxonomies for Brew & Bean.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register menu category taxonomy.
 */
function brew_bean_register_taxonomies() {
	register_taxonomy(
		'bb_menu_category',
		'bb_menu_item',
		array(
			'labels'            => array(
				'name'              => __( 'Menu Categories', 'brew-bean' ),
				'singular_name'     => __( 'Menu Category', 'brew-bean' ),
				'search_items'      => __( 'Search Categories', 'brew-bean' ),
				'all_items'         => __( 'All Categories', 'brew-bean' ),
				'parent_item'       => __( 'Parent Category', 'brew-bean' ),
				'parent_item_colon' => __( 'Parent Category:', 'brew-bean' ),
				'edit_item'         => __( 'Edit Category', 'brew-bean' ),
				'update_item'       => __( 'Update Category', 'brew-bean' ),
				'add_new_item'      => __( 'Add New Category', 'brew-bean' ),
				'new_item_name'     => __( 'New Category Name', 'brew-bean' ),
				'menu_name'         => __( 'Categories', 'brew-bean' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'menu-category' ),
		)
	);
}
add_action( 'init', 'brew_bean_register_taxonomies' );
