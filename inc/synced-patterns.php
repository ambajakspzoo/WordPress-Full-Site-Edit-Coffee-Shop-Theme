<?php
/**
 * Seed synced patterns editable in the Site Editor.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create synced patterns on theme activation.
 */
function brew_bean_seed_synced_patterns() {
	if ( get_option( 'brew_bean_synced_patterns_seeded' ) ) {
		return;
	}

	$patterns = array(
		array(
			'title'   => __( "Today's Special", 'brew-bean' ),
			'content' => '<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"color":{"background":"var:preset|color|cream"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-background" style="background-color:var(--wp--preset--color--cream)"><!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><strong>Today\'s special:</strong> Cinnamon oat latte — $5.25 all day</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->',
		),
		array(
			'title'   => __( 'Seasonal Hours Notice', 'brew-bean' ),
			'content' => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"color":{"background":"var:preset|color|sage","text":"var:preset|color|foam"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-text-color has-background" style="color:var(--wp--preset--color--foam);background-color:var(--wp--preset--color--sage)"><!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size">Holiday hours: Christmas Eve 8am–2pm · Closed Christmas Day</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->',
		),
		array(
			'title'   => __( 'Footer Promo', 'brew-bean' ),
			'content' => '<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size">🎁 Gift cards available at the counter — the perfect present for coffee lovers.</p>
<!-- /wp:paragraph -->',
		),
	);

	foreach ( $patterns as $pattern ) {
		$existing = get_posts(
			array(
				'post_type'      => 'wp_block',
				'title'          => $pattern['title'],
				'posts_per_page' => 1,
				'post_status'    => 'any',
			)
		);

		if ( $existing ) {
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'wp_block',
				'post_title'   => $pattern['title'],
				'post_content' => $pattern['content'],
				'post_status'  => 'publish',
			)
		);

		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, 'wp_pattern_sync_status', 'synced' );
		}
	}

	update_option( 'brew_bean_synced_patterns_seeded', 1 );
}
add_action( 'after_switch_theme', 'brew_bean_seed_synced_patterns' );
add_action( 'init', 'brew_bean_seed_synced_patterns', 25 );
