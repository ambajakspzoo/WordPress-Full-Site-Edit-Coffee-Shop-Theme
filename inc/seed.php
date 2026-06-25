<?php
/**
 * Seed demo content for Brew & Bean CPTs.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seed menu items and testimonials on theme activation.
 */
function brew_bean_seed_demo_content() {
	if ( get_option( 'brew_bean_seeded' ) ) {
		return;
	}

	brew_bean_seed_testimonials();
	update_option( 'brew_bean_seeded', 1 );
}
add_action( 'after_switch_theme', 'brew_bean_seed_demo_content' );

/**
 * Seed or refresh the full categorized menu (v2).
 */
function brew_bean_seed_menu_v2() {
	if ( get_option( 'brew_bean_menu_v2_seeded' ) ) {
		return;
	}

	$categories = array(
		'coffee'    => __( 'Coffee', 'brew-bean' ),
		'tea'       => __( 'Tea', 'brew-bean' ),
		'cakes'     => __( 'Cakes', 'brew-bean' ),
		'pancakes'  => __( 'Pancakes', 'brew-bean' ),
		'ice-cream' => __( 'Ice Cream', 'brew-bean' ),
		'other'     => __( 'Other', 'brew-bean' ),
	);

	$term_ids = array();

	foreach ( $categories as $slug => $name ) {
		$existing = get_term_by( 'slug', $slug, 'bb_menu_category' );
		if ( $existing ) {
			$term_ids[ $slug ] = (int) $existing->term_id;
		} else {
			$result = wp_insert_term( $name, 'bb_menu_category', array( 'slug' => $slug ) );
			if ( ! is_wp_error( $result ) ) {
				$term_ids[ $slug ] = (int) $result['term_id'];
			}
		}
	}

	$existing_items = get_posts(
		array(
			'post_type'      => 'bb_menu_item',
			'posts_per_page' => -1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);

	foreach ( $existing_items as $post_id ) {
		wp_delete_post( $post_id, true );
	}

	$menu_items = array(
		// Coffee.
		array( 'category' => 'coffee', 'title' => 'House Espresso', 'description' => 'Rich, chocolatey shot from our seasonal blend.', 'price' => '$3.50' ),
		array( 'category' => 'coffee', 'title' => 'Cortado', 'description' => 'Equal parts espresso and steamed milk.', 'price' => '$4.25' ),
		array( 'category' => 'coffee', 'title' => 'Pour Over', 'description' => 'Single-origin, brewed to order.', 'price' => '$5.00' ),
		array( 'category' => 'coffee', 'title' => 'Oat Latte', 'description' => 'Espresso with silky oat milk and vanilla.', 'price' => '$5.50' ),
		array( 'category' => 'coffee', 'title' => 'Cold Brew', 'description' => 'Steeped 18 hours. Bold and smooth.', 'price' => '$4.75' ),
		array( 'category' => 'coffee', 'title' => 'Cappuccino', 'description' => 'Espresso, steamed milk, and thick foam.', 'price' => '$4.95' ),
		array( 'category' => 'coffee', 'title' => 'Mocha', 'description' => 'Espresso with dark chocolate and steamed milk.', 'price' => '$5.25' ),
		array( 'category' => 'coffee', 'title' => 'Flat White', 'description' => 'Velvety microfoam over a double ristretto.', 'price' => '$5.15' ),
		// Tea.
		array( 'category' => 'tea', 'title' => 'English Breakfast', 'description' => 'Bold black tea, perfect with milk.', 'price' => '$3.25' ),
		array( 'category' => 'tea', 'title' => 'Earl Grey', 'description' => 'Black tea with bergamot.', 'price' => '$3.25' ),
		array( 'category' => 'tea', 'title' => 'Chamomile', 'description' => 'Calming herbal infusion.', 'price' => '$3.50' ),
		array( 'category' => 'tea', 'title' => 'Peppermint', 'description' => 'Refreshing caffeine-free mint tea.', 'price' => '$3.50' ),
		array( 'category' => 'tea', 'title' => 'Matcha Latte', 'description' => 'Ceremonial grade matcha with steamed milk.', 'price' => '$5.75' ),
		array( 'category' => 'tea', 'title' => 'Chai Latte', 'description' => 'Spiced tea concentrate with steamed milk.', 'price' => '$5.25' ),
		array( 'category' => 'tea', 'title' => 'Iced Green Tea', 'description' => 'Light and grassy, lightly sweetened.', 'price' => '$4.00' ),
		// Cakes.
		array( 'category' => 'cakes', 'title' => 'Almond Croissant', 'description' => 'Buttery, flaky, filled with almond cream.', 'price' => '$4.50' ),
		array( 'category' => 'cakes', 'title' => 'Chocolate Layer Cake', 'description' => 'Dark chocolate sponge with ganache.', 'price' => '$6.50' ),
		array( 'category' => 'cakes', 'title' => 'Carrot Cake', 'description' => 'Walnuts, cream cheese frosting, warm spices.', 'price' => '$6.00' ),
		array( 'category' => 'cakes', 'title' => 'Lemon Drizzle', 'description' => 'Moist sponge with citrus glaze.', 'price' => '$5.50' ),
		array( 'category' => 'cakes', 'title' => 'Red Velvet Cupcake', 'description' => 'Cocoa cake with cream cheese topping.', 'price' => '$4.25' ),
		array( 'category' => 'cakes', 'title' => 'Cheesecake Slice', 'description' => 'New York style, berry compote.', 'price' => '$6.75' ),
		array( 'category' => 'cakes', 'title' => 'Banana Bread', 'description' => 'Toasted, served with butter.', 'price' => '$4.00' ),
		// Pancakes.
		array( 'category' => 'pancakes', 'title' => 'Classic Stack', 'description' => 'Three fluffy pancakes with maple syrup.', 'price' => '$9.50' ),
		array( 'category' => 'pancakes', 'title' => 'Blueberry Pancakes', 'description' => 'Fresh blueberries folded into the batter.', 'price' => '$10.50' ),
		array( 'category' => 'pancakes', 'title' => 'Chocolate Chip', 'description' => 'Studded with dark chocolate chips.', 'price' => '$10.00' ),
		array( 'category' => 'pancakes', 'title' => 'Banana & Walnut', 'description' => 'Caramelized banana, toasted walnuts.', 'price' => '$11.00' ),
		array( 'category' => 'pancakes', 'title' => 'Savory Herb', 'description' => 'Chives, cheddar, sour cream on the side.', 'price' => '$10.50' ),
		// Ice cream.
		array( 'category' => 'ice-cream', 'title' => 'Vanilla Bean', 'description' => 'Single scoop, madagascar vanilla.', 'price' => '$4.00' ),
		array( 'category' => 'ice-cream', 'title' => 'Dark Chocolate', 'description' => 'Rich 70% cocoa gelato.', 'price' => '$4.25' ),
		array( 'category' => 'ice-cream', 'title' => 'Strawberry', 'description' => 'Made with local strawberries.', 'price' => '$4.25' ),
		array( 'category' => 'ice-cream', 'title' => 'Salted Caramel', 'description' => 'Sweet, salty, and creamy.', 'price' => '$4.50' ),
		array( 'category' => 'ice-cream', 'title' => 'Affogato', 'description' => 'Vanilla scoop drowned in espresso.', 'price' => '$6.00' ),
		array( 'category' => 'ice-cream', 'title' => 'Ice Cream Sundae', 'description' => 'Two scoops, whipped cream, cherry.', 'price' => '$7.50' ),
		// Other.
		array( 'category' => 'other', 'title' => 'Avocado Toast', 'description' => 'Sourdough, chili flakes, olive oil.', 'price' => '$8.50' ),
		array( 'category' => 'other', 'title' => 'Granola Bowl', 'description' => 'Yogurt, honey, seasonal fruit.', 'price' => '$7.75' ),
		array( 'category' => 'other', 'title' => 'Ham & Cheese Panini', 'description' => 'Pressed on ciabatta, side salad.', 'price' => '$9.25' ),
		array( 'category' => 'other', 'title' => 'Soup of the Day', 'description' => 'Ask your barista for today\'s batch.', 'price' => '$6.50' ),
		array( 'category' => 'other', 'title' => 'Kids Hot Chocolate', 'description' => 'Smaller cup, marshmallows optional.', 'price' => '$3.75' ),
	);

	foreach ( $menu_items as $index => $item ) {
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'bb_menu_item',
				'post_title'   => $item['title'],
				'post_content' => $item['description'],
				'post_excerpt' => $item['description'],
				'post_status'  => 'publish',
				'menu_order'   => $index,
			)
		);

		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, 'bb_price', $item['price'] );
			if ( isset( $term_ids[ $item['category'] ] ) ) {
				wp_set_object_terms( $post_id, array( $term_ids[ $item['category'] ] ), 'bb_menu_category' );
			}
		}
	}

	update_option( 'brew_bean_menu_v2_seeded', 1 );
}
add_action( 'after_switch_theme', 'brew_bean_seed_menu_v2' );
add_action( 'init', 'brew_bean_seed_menu_v2', 20 );

/**
 * Seed testimonials.
 */
function brew_bean_seed_testimonials() {
	if ( get_posts( array( 'post_type' => 'bb_testimonial', 'posts_per_page' => 1 ) ) ) {
		return;
	}

	$testimonials = array(
		array(
			'author' => 'Sarah M.',
			'role'   => 'Regular customer',
			'quote'  => 'Best cortado in the neighborhood. I stop in every morning before work.',
		),
		array(
			'author' => 'James L.',
			'role'   => 'Local freelancer',
			'quote'  => 'Warm atmosphere, fast Wi-Fi, and the pour over is always on point.',
		),
		array(
			'author' => 'Elena R.',
			'role'   => 'Weekend regular',
			'quote'  => 'The almond croissants are unreal. This place feels like a second living room.',
		),
	);

	foreach ( $testimonials as $index => $item ) {
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'bb_testimonial',
				'post_title'   => $item['author'],
				'post_content' => $item['quote'],
				'post_status'  => 'publish',
				'menu_order'   => $index,
			)
		);

		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, 'bb_author_role', $item['role'] );
		}
	}
}
