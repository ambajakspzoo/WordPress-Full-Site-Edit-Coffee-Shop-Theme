<?php
/**
 * Register classic widget areas for sidebar template parts.
 *
 * Block themes use template parts for sidebars; this also enables
 * Appearance → Widgets and the Legacy Widget block in the Site Editor.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register widget areas.
 */
function brew_bean_register_widget_areas() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'brew-bean' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Widgets shown in sidebar templates. Add blocks in the Sidebar template part, or assign widgets here and insert Legacy Widget blocks.', 'brew-bean' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'brew_bean_register_widget_areas' );
