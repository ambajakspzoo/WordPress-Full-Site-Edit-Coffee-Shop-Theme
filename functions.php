<?php
/**
 * Brew & Bean theme functions.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/taxonomies.php';
require get_template_directory() . '/inc/meta.php';
require get_template_directory() . '/inc/rest-api.php';
require get_template_directory() . '/inc/block-styles.php';
require get_template_directory() . '/inc/block-bindings.php';
require get_template_directory() . '/inc/synced-patterns.php';
require get_template_directory() . '/inc/seed.php';
require get_template_directory() . '/inc/seed-pages.php';
require get_template_directory() . '/inc/seed-posts.php';
require get_template_directory() . '/inc/widget-areas.php';

/**
 * Enqueue Google Fonts and theme stylesheet.
 */
function brew_bean_enqueue_assets() {
	wp_enqueue_style(
		'brew-bean-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'brew-bean-style',
		get_stylesheet_uri(),
		array( 'brew-bean-fonts' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'brew_bean_enqueue_assets' );
add_action( 'enqueue_block_editor_assets', 'brew_bean_enqueue_assets' );

/**
 * Register custom Gutenberg blocks built with React.
 */
function brew_bean_register_blocks() {
	$blocks = array( 'hero', 'menu', 'opening-hours', 'gallery', 'testimonials' );

	foreach ( $blocks as $block ) {
		$block_dir = get_template_directory() . '/build/' . $block;

		if ( file_exists( $block_dir . '/block.json' ) ) {
			register_block_type( $block_dir );
		}
	}
}
add_action( 'init', 'brew_bean_register_blocks' );

/**
 * Register block pattern categories.
 */
function brew_bean_register_pattern_categories() {
	register_block_pattern_category(
		'brew-bean',
		array(
			'label' => __( 'Brew & Bean', 'brew-bean' ),
		)
	);
}
add_action( 'init', 'brew_bean_register_pattern_categories' );

/**
 * Register custom block category for theme blocks.
 *
 * @param array $categories Existing block categories.
 * @return array
 */
function brew_bean_block_categories( $categories ) {
	return array_merge(
		$categories,
		array(
			array(
				'slug'  => 'brew-bean',
				'title' => __( 'Brew & Bean', 'brew-bean' ),
			),
		)
	);
}
add_filter( 'block_categories_all', 'brew_bean_block_categories' );
