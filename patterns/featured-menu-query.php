<?php
/**
 * Title: Featured Menu Items
 * Slug: brew-bean/featured-menu-query
 * Categories: brew-bean
 */
?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center">Featured This Week</h2>
	<!-- /wp:heading -->

	<!-- wp:query {"queryId":4,"query":{"perPage":3,"pages":0,"offset":0,"postType":"bb_menu_item","order":"asc","orderBy":"menu_order","inherit":false}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:group {"className":"is-style-bb-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-bb-card">
				<!-- wp:post-featured-image {"aspectRatio":"4/3","style":{"border":{"radius":"6px"}}} /-->
				<!-- wp:post-title {"level":3,"fontSize":"large"} /-->
				<!-- wp:post-excerpt {"fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"align":"center"} -->
			<p class="has-text-align-center">Add menu items in the admin to feature them here.</p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
