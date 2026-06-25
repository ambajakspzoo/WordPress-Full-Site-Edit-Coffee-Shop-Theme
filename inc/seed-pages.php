<?php
/**
 * Seed demo pages for Brew & Bean.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create About and Contact pages with starter patterns.
 */
function brew_bean_seed_pages() {
	if ( get_option( 'brew_bean_pages_seeded' ) ) {
		return;
	}

	$pages = array(
		array(
			'title'    => 'About',
			'slug'     => 'about',
			'pattern'  => 'brew-bean/about-page',
			'template' => 'page',
		),
		array(
			'title'    => 'Contact',
			'slug'     => 'contact',
			'pattern'  => 'brew-bean/contact-page',
			'template' => 'page',
		),
		array(
			'title'    => 'Blog',
			'slug'     => 'blog',
			'content'  => '',
			'template' => 'page',
		),
	);

	$blog_page_id = 0;

	foreach ( $pages as $page ) {
		$existing = get_page_by_path( $page['slug'] );
		if ( $existing ) {
			if ( 'blog' === $page['slug'] ) {
				$blog_page_id = $existing->ID;
			}
			continue;
		}

		$content = isset( $page['content'] ) ? $page['content'] : '';

		if ( ! empty( $page['pattern'] ) ) {
			$registry = WP_Block_Patterns_Registry::get_instance();
			if ( $registry->is_registered( $page['pattern'] ) ) {
				$pattern = $registry->get_registered( $page['pattern'] );
				$content = $pattern['content'];
			}
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => $page['title'],
				'post_name'    => $page['slug'],
				'post_content' => $content,
				'post_status'  => 'publish',
			)
		);

		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_wp_page_template', $page['template'] );
			if ( 'blog' === $page['slug'] ) {
				$blog_page_id = $post_id;
			}
		}
	}

	if ( $blog_page_id ) {
		update_option( 'page_for_posts', $blog_page_id );
	}

	// Seed a sample blog post.
	if ( ! get_posts( array( 'post_type' => 'post', 'posts_per_page' => 1 ) ) ) {
		wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_title'   => 'Meet our new Ethiopian single-origin',
				'post_content' => '<!-- wp:paragraph -->
<p>We just unloaded a fresh batch of washed Ethiopian beans with notes of bergamot and honey. Available for pour over and retail bags all week.</p>
<!-- /wp:paragraph -->',
				'post_status'  => 'publish',
				'post_excerpt' => 'Fresh Ethiopian beans with notes of bergamot and honey — now on the bar and in retail bags.',
			)
		);
	}

	update_option( 'brew_bean_pages_seeded', 1 );
}
add_action( 'after_switch_theme', 'brew_bean_seed_pages' );
add_action( 'init', 'brew_bean_seed_pages', 25 );
