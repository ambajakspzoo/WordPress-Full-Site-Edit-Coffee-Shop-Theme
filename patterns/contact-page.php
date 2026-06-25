<?php
/**
 * Title: Contact Page
 * Slug: brew-bean/contact-page
 * Categories: brew-bean
 * Block Types: core/post-content
 */
?>
<!-- wp:brew-bean/hero {"align":"full","title":"Get in Touch","tagline":"Questions, catering inquiries, or just want to say hello? We'd love to hear from you.","ctaText":"Call Us","ctaUrl":"tel:+15551234567"} /-->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns">
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading">Location</h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>142 Maple Street<br>Downtown</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><a href="tel:+15551234567">(555) 123-4567</a><br><a href="mailto:hello@brewbean.coffee">hello@brewbean.coffee</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:brew-bean/opening-hours /-->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:group {"className":"bb-faq is-style-bb-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group bb-faq is-style-bb-card">
	<!-- wp:heading {"level":3} -->
	<h3 class="wp-block-heading">FAQ</h3>
	<!-- /wp:heading -->

	<!-- wp:details -->
	<details class="wp-block-details"><summary>Do you offer catering?</summary><!-- wp:paragraph {"placeholder":"Type / to add a hidden block"} -->
	<p>Yes! We cater meetings and events. Email us at hello@brewbean.coffee for menus and pricing.</p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details"><summary>Is there Wi-Fi?</summary><!-- wp:paragraph -->
	<p>Free Wi-Fi for all guests. Password is posted at the counter.</p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details"><summary>Do you have vegan options?</summary><!-- wp:paragraph -->
	<p>Absolutely — oat milk, plant-based pastries, and several vegan menu items.</p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->
</div>
<!-- /wp:group -->
