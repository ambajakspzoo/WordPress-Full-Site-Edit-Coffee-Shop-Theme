<!-- wp:group {"className":"bb-blog","layout":{"type":"default"}} -->
<div class="wp-block-group bb-blog">
	<!-- wp:heading {"textAlign":"center","level":2,"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">From the Journal</h2>
	<!-- /wp:heading -->

	<!-- wp:query {"queryId":3,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
	<div class="wp-block-query bb-blog-query">
		<!-- wp:post-template {"className":"bb-blog-grid","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:group {"className":"bb-blog-card","layout":{"type":"default"}} -->
			<div class="wp-block-group bb-blog-card">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"bb-blog-card__image"} /-->

				<!-- wp:group {"className":"bb-blog-card__body","layout":{"type":"default"}} -->
				<div class="wp-block-group bb-blog-card__body">
					<!-- wp:post-terms {"term":"category","className":"bb-blog-card__terms"} /-->
					<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /-->
					<!-- wp:post-date {"format":"M j, Y","fontSize":"small","className":"bb-blog-card__date"} /-->
					<!-- wp:post-excerpt {"moreText":"Read article →","excerptLength":18,"className":"bb-blog-card__excerpt"} /-->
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
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
