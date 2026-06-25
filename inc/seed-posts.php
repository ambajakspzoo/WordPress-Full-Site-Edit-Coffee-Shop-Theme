<?php
/**
 * Seed blog posts and categories.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seed blog categories and posts.
 */
function brew_bean_seed_blog_posts() {
	if ( get_option( 'brew_bean_posts_seeded' ) ) {
		return;
	}

	$categories = array(
		'roasts'   => __( 'Roasts', 'brew-bean' ),
		'recipes'  => __( 'Recipes', 'brew-bean' ),
		'shop'     => __( 'Shop News', 'brew-bean' ),
		'events'   => __( 'Events', 'brew-bean' ),
	);

	$term_ids = array();

	foreach ( $categories as $slug => $name ) {
		$existing = get_term_by( 'slug', $slug, 'category' );
		if ( $existing ) {
			$term_ids[ $slug ] = (int) $existing->term_id;
		} else {
			$result = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			if ( ! is_wp_error( $result ) ) {
				$term_ids[ $slug ] = (int) $result['term_id'];
			}
		}
	}

	// Remove default Hello World post.
	$hello = get_posts(
		array(
			'post_type'   => 'post',
			'name'        => 'hello-world',
			'numberposts' => 1,
		)
	);
	if ( $hello ) {
		wp_delete_post( $hello[0]->ID, true );
	}

	$posts = array(
		array(
			'title'    => 'Meet our new Ethiopian single-origin',
			'slug'     => 'ethiopian-single-origin',
			'category' => 'roasts',
			'excerpt'  => 'Fresh Ethiopian beans with notes of bergamot and honey — now on the bar and in retail bags.',
			'content'  => '<!-- wp:paragraph -->
<p>We just unloaded a fresh batch of washed Ethiopian beans with notes of bergamot and honey. Bright, tea-like, and perfect for a morning pour over.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Ask your barista about our weekend cupping — every Saturday at 10am.</p>
<!-- /wp:paragraph -->',
			'days_ago' => 2,
		),
		array(
			'title'    => 'How we roast in small batches',
			'slug'     => 'small-batch-roasting',
			'category' => 'roasts',
			'excerpt'  => 'A look inside our weekly roasting schedule and why smaller batches taste better.',
			'content'  => '<!-- wp:paragraph -->
<p>Every Monday and Thursday we fire up our 5kg roaster and work through a tight lineup of origins. Small batches mean we can dial in each coffee precisely — no rushing, no blending for volume.</p>
<!-- /wp:paragraph -->

<!-- wp:quote {"className":"is-style-bb-pullquote"} -->
<blockquote class="wp-block-quote is-style-bb-pullquote"><p>Fresh coffee is not a marketing line for us. It is the whole point.</p></blockquote>
<!-- /wp:quote -->',
			'days_ago' => 5,
		),
		array(
			'title'    => 'The perfect home cold brew ratio',
			'slug'     => 'home-cold-brew-ratio',
			'category' => 'recipes',
			'excerpt'  => 'Our baristas share the 1:8 ratio they use for smooth, café-quality cold brew at home.',
			'content'  => '<!-- wp:paragraph -->
<p>Combine 100g of coarsely ground coffee with 800ml of cold filtered water. Steep 16–18 hours in the fridge, then strain through a fine mesh bag.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Dilute to taste with water or milk. Keeps beautifully for up to a week.</p>
<!-- /wp:paragraph -->',
			'days_ago' => 8,
		),
		array(
			'title'    => 'Weekend brunch: oat latte pancakes',
			'slug'     => 'oat-latte-pancakes',
			'category' => 'recipes',
			'excerpt'  => 'Fluffy pancakes made with our house oat latte — a crowd favourite from the kitchen.',
			'content'  => '<!-- wp:paragraph -->
<p>Replace half the milk in your favourite pancake batter with a freshly steamed oat latte. Add a pinch of cinnamon and a dash of vanilla. Serve with maple syrup and a shot of espresso on the side.</p>
<!-- /wp:paragraph -->',
			'days_ago' => 12,
		),
		array(
			'title'    => 'We expanded our pastry case',
			'slug'     => 'expanded-pastry-case',
			'category' => 'shop',
			'excerpt'  => 'New almond croissants, sourdough toast, and gluten-free brownies from our bakery partners.',
			'content'  => '<!-- wp:paragraph -->
<p>Starting this week, our pastry case is stocked daily by Riverside Bakery. Look for almond croissants before 10am — they go fast.</p>
<!-- /wp:paragraph -->',
			'days_ago' => 15,
		),
		array(
			'title'    => 'Introducing our loyalty stamp card',
			'slug'     => 'loyalty-stamp-card',
			'category' => 'shop',
			'excerpt'  => 'Buy nine drinks, get the tenth free. Pick up a card at the counter.',
			'content'  => '<!-- wp:paragraph -->
<p>We wanted a simple way to say thank you to regulars. No apps, no accounts — just a paper card and a free drink when you fill it up.</p>
<!-- /wp:paragraph -->',
			'days_ago' => 18,
		),
		array(
			'title'    => 'Live acoustic night — first Friday monthly',
			'slug'     => 'live-acoustic-night',
			'category' => 'events',
			'excerpt'  => 'Local musicians, pour overs, and late hours on the first Friday of every month.',
			'content'  => '<!-- wp:paragraph -->
<p>Doors open at 6pm. Music starts at 7. We keep the espresso machine running until 9pm and serve a special evening menu of affogatos and night-cap cortados.</p>
<!-- /wp:paragraph -->',
			'days_ago' => 21,
		),
		array(
			'title'    => 'Latte art throwdown recap',
			'slug'     => 'latte-art-throwdown',
			'category' => 'events',
			'excerpt'  => 'Six baristas, three rounds, one very impressive swan pour from Maya.',
			'content'  => '<!-- wp:paragraph -->
<p>Thank you to everyone who packed the shop last Saturday. Maya took home the trophy with a three-layer tulip, and we raised $400 for the community garden.</p>
<!-- /wp:paragraph -->',
			'days_ago' => 28,
		),
		array(
			'title'    => 'Why we switched to compostable cups',
			'slug'     => 'compostable-cups',
			'category' => 'shop',
			'excerpt'  => 'A small change with a big impact — all to-go cups and lids are now fully compostable.',
			'content'  => '<!-- wp:paragraph -->
<p>We tested half a dozen suppliers before landing on one that holds up to hot drinks without tasting like paper. Bring your own cup for an extra $0.25 off every drink.</p>
<!-- /wp:paragraph -->',
			'days_ago' => 32,
		),
		array(
			'title'    => 'Colombian honey-process landing next week',
			'slug'     => 'colombian-honey-process',
			'category' => 'roasts',
			'excerpt'  => 'Stone fruit sweetness and a silky body — our next featured single-origin.',
			'content'  => '<!-- wp:paragraph -->
<p>The lot arrives Tuesday. We will offer it as pour over and batch brew for two weeks before it moves into our espresso blend rotation.</p>
<!-- /wp:paragraph -->',
			'days_ago' => 35,
		),
		array(
			'title'    => 'Five-minute iced matcha at home',
			'slug'     => 'iced-matcha-at-home',
			'category' => 'recipes',
			'excerpt'  => 'Whisk, shake, pour — our barista recipe for bright green iced matcha.',
			'content'  => '<!-- wp:paragraph -->
<p>Sift 2g of ceremonial matcha into a jar. Add 60ml of hot water and whisk until smooth. Fill a glass with ice, add the matcha, top with oat milk, and shake hard for 10 seconds.</p>
<!-- /wp:paragraph -->',
			'days_ago' => 40,
		),
		array(
			'title'    => 'Holiday hours and gift card bundles',
			'slug'     => 'holiday-hours-gift-cards',
			'category' => 'shop',
			'excerpt'  => 'Planning ahead for the season — updated hours and gift card deals at the counter.',
			'content'  => '<!-- wp:paragraph -->
<p>We will be open Christmas Eve from 8am–2pm and closed Christmas Day. Gift card bundles: buy $50, get $10 bonus through December 31.</p>
<!-- /wp:paragraph -->',
			'days_ago' => 45,
		),
	);

	foreach ( $posts as $post ) {
		$existing = get_posts(
			array(
				'post_type'   => 'post',
				'name'        => $post['slug'],
				'numberposts' => 1,
			)
		);
		if ( $existing ) {
			continue;
		}

		$post_date = gmdate( 'Y-m-d H:i:s', strtotime( '-' . $post['days_ago'] . ' days' ) );

		$post_id = wp_insert_post(
			array(
				'post_type'      => 'post',
				'post_title'     => $post['title'],
				'post_name'      => $post['slug'],
				'post_content'   => $post['content'],
				'post_excerpt'   => $post['excerpt'],
				'post_status'    => 'publish',
				'post_date'      => $post_date,
				'post_date_gmt'  => $post_date,
				'comment_status' => 'closed',
			)
		);

		if ( $post_id && ! is_wp_error( $post_id ) && isset( $term_ids[ $post['category'] ] ) ) {
			wp_set_object_terms( $post_id, array( $term_ids[ $post['category'] ] ), 'category' );
		}
	}

	update_option( 'brew_bean_posts_seeded', 1 );
}
add_action( 'after_switch_theme', 'brew_bean_seed_blog_posts' );
add_action( 'init', 'brew_bean_seed_blog_posts', 25 );
