<?php
/**
 * Post meta for Brew & Bean CPTs.
 *
 * @package BrewBean
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom fields exposed to the REST API.
 */
function brew_bean_register_meta() {
	register_post_meta(
		'bb_menu_item',
		'bb_price',
		array(
			'single'            => true,
			'type'              => 'string',
			'show_in_rest'      => true,
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	register_post_meta(
		'bb_testimonial',
		'bb_author_role',
		array(
			'single'            => true,
			'type'              => 'string',
			'show_in_rest'      => true,
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
}
add_action( 'init', 'brew_bean_register_meta' );

/**
 * Register meta boxes for classic editor-style admin UI.
 */
function brew_bean_register_meta_boxes() {
	add_meta_box(
		'bb_menu_item_price',
		__( 'Price', 'brew-bean' ),
		'brew_bean_render_menu_price_meta_box',
		'bb_menu_item',
		'side',
		'high'
	);

	add_meta_box(
		'bb_testimonial_role',
		__( 'Author Role', 'brew-bean' ),
		'brew_bean_render_testimonial_role_meta_box',
		'bb_testimonial',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'brew_bean_register_meta_boxes' );

/**
 * Render menu item price field.
 *
 * @param WP_Post $post Current post.
 */
function brew_bean_render_menu_price_meta_box( $post ) {
	wp_nonce_field( 'bb_save_menu_price', 'bb_menu_price_nonce' );
	$price = get_post_meta( $post->ID, 'bb_price', true );
	?>
	<p>
		<label for="bb_price"><?php esc_html_e( 'Price', 'brew-bean' ); ?></label>
		<input type="text" id="bb_price" name="bb_price" value="<?php echo esc_attr( $price ); ?>" class="widefat" placeholder="$4.50" />
	</p>
	<?php
}

/**
 * Render testimonial author role field.
 *
 * @param WP_Post $post Current post.
 */
function brew_bean_render_testimonial_role_meta_box( $post ) {
	wp_nonce_field( 'bb_save_testimonial_role', 'bb_testimonial_role_nonce' );
	$role = get_post_meta( $post->ID, 'bb_author_role', true );
	?>
	<p>
		<label for="bb_author_role"><?php esc_html_e( 'Role or subtitle', 'brew-bean' ); ?></label>
		<input type="text" id="bb_author_role" name="bb_author_role" value="<?php echo esc_attr( $role ); ?>" class="widefat" placeholder="<?php esc_attr_e( 'Regular customer', 'brew-bean' ); ?>" />
	</p>
	<?php
}

/**
 * Save menu item price meta.
 *
 * @param int $post_id Post ID.
 */
function brew_bean_save_menu_price_meta( $post_id ) {
	if ( ! isset( $_POST['bb_menu_price_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bb_menu_price_nonce'] ) ), 'bb_save_menu_price' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['bb_price'] ) ) {
		update_post_meta( $post_id, 'bb_price', sanitize_text_field( wp_unslash( $_POST['bb_price'] ) ) );
	}
}
add_action( 'save_post_bb_menu_item', 'brew_bean_save_menu_price_meta' );

/**
 * Save testimonial role meta.
 *
 * @param int $post_id Post ID.
 */
function brew_bean_save_testimonial_role_meta( $post_id ) {
	if ( ! isset( $_POST['bb_testimonial_role_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bb_testimonial_role_nonce'] ) ), 'bb_save_testimonial_role' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['bb_author_role'] ) ) {
		update_post_meta( $post_id, 'bb_author_role', sanitize_text_field( wp_unslash( $_POST['bb_author_role'] ) ) );
	}
}
add_action( 'save_post_bb_testimonial', 'brew_bean_save_testimonial_role_meta' );
