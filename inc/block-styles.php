<?php
/**
 * Register custom block styles.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Brew & Bean block style variations.
 */
function brew_bean_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'bb-outline',
			'label' => __( 'Outline', 'brew-bean' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'bb-ghost',
			'label' => __( 'Ghost', 'brew-bean' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'bb-card',
			'label' => __( 'Card', 'brew-bean' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'bb-pullquote',
			'label' => __( 'Pull Quote', 'brew-bean' ),
		)
	);
}
add_action( 'init', 'brew_bean_register_block_styles' );

/**
 * Register navigation menu locations for the Navigation block.
 */
function brew_bean_register_nav_menus() {
	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'brew-bean' ),
			'footer'  => __( 'Footer Navigation', 'brew-bean' ),
		)
	);
}
add_action( 'after_setup_theme', 'brew_bean_register_nav_menus' );
