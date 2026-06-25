import { createRoot } from '@wordpress/element';
import domReady from '@wordpress/dom-ready';
import TestimonialsSlider from './components/TestimonialsSlider';

function mountTestimonialBlocks() {
	const blocks = document.querySelectorAll( '.wp-block-brew-bean-testimonials' );

	blocks.forEach( ( block ) => {
		const mount = block.querySelector( '.brew-bean-testimonials__mount' );
		if ( ! mount || mount.dataset.mounted ) {
			return;
		}

		mount.dataset.mounted = 'true';

		const autoplay = block.dataset.autoplay !== 'false';
		const autoplaySpeed = parseInt( block.dataset.autoplaySpeed, 10 ) || 6;

		const root = createRoot( mount );
		root.render(
			<TestimonialsSlider
				autoplay={ autoplay }
				autoplaySpeed={ autoplaySpeed }
			/>
		);
	} );
}

domReady( mountTestimonialBlocks );
