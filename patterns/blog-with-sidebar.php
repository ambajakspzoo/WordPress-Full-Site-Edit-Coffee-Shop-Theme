<?php
/**
 * Title: Blog Index with Sidebar
 * Slug: brew-bean/blog-with-sidebar
 * Categories: brew-bean
 * Description: Full-width blog grid with a sidebar for widgets and navigation.
 */
?>
<!-- wp:columns {"className":"bb-with-sidebar","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns bb-with-sidebar">
	<!-- wp:column {"width":"72%"} -->
	<div class="wp-block-column" style="flex-basis:72%">
		<!-- wp:group {"className":"bb-blog-hero","layout":{"type":"default"}} -->
		<div class="wp-block-group bb-blog-hero">
			<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xx-large"} -->
			<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size">The Brew Journal</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
			<p class="has-text-align-center has-large-font-size">Roasting notes, seasonal recipes, and stories from behind the bar.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:query {"queryId":20,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true}} -->
		<div class="wp-block-query bb-blog-query">
			<!-- wp:post-template {"className":"bb-blog-grid","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":2}} -->
				<!-- wp:group {"className":"bb-blog-card","layout":{"type":"default"}} -->
				<div class="wp-block-group bb-blog-card">
					<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"bb-blog-card__image"} /-->

					<!-- wp:group {"className":"bb-blog-card__body","layout":{"type":"default"}} -->
					<div class="wp-block-group bb-blog-card__body">
						<!-- wp:post-terms {"term":"category","className":"bb-blog-card__terms"} /-->
						<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /-->
						<!-- wp:post-date {"format":"M j, Y","fontSize":"small","className":"bb-blog-card__date"} /-->
						<!-- wp:post-excerpt {"moreText":"Read article →","excerptLength":22,"className":"bb-blog-card__excerpt"} /-->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			<!-- /wp:post-template -->

			<!-- wp:query-no-results -->
				<!-- wp:paragraph {"align":"center"} -->
				<p class="has-text-align-center">No posts yet. Check back soon for news from the roastery.</p>
				<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->

			<!-- wp:query-pagination {"className":"bb-blog-pagination","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
				<!-- wp:query-pagination-previous {"label":"Newer"} /-->
				<!-- wp:query-pagination-numbers /-->
				<!-- wp:query-pagination-next {"label":"Older"} /-->
			<!-- /wp:query-pagination -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"28%","className":"bb-sidebar-column"} -->
	<div class="wp-block-column bb-sidebar-column" style="flex-basis:28%">
		<!-- wp:template-part {"slug":"sidebar","area":"sidebar"} /-->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
