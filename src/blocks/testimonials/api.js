/**
 * Testimonials REST client with cache.
 */

let testimonialsCache = null;

function getConfig() {
	if ( window.wpApiSettings ) {
		return {
			apiUrl: window.wpApiSettings.root,
			nonce: window.wpApiSettings.nonce || '',
		};
	}

	return (
		window.brewBeanTestimonials || {
			apiUrl: '/wp-json/',
			nonce: '',
		}
	);
}

async function apiFetch( path ) {
	const { apiUrl, nonce } = getConfig();
	const headers = {};

	if ( nonce ) {
		headers[ 'X-WP-Nonce' ] = nonce;
	}

	const response = await fetch( `${ apiUrl }${ path }`, { headers } );

	if ( ! response.ok ) {
		throw new Error( `Testimonials API error: ${ response.status }` );
	}

	return response.json();
}

/**
 * Fetch all testimonials (cached).
 *
 * @return {Promise<Array>}
 */
export async function fetchTestimonials() {
	if ( testimonialsCache ) {
		return testimonialsCache;
	}

	const items = await apiFetch(
		'wp/v2/bb_testimonial?per_page=100&orderby=menu_order&order=asc'
	);
	testimonialsCache = items;
	return items;
}

export function clearTestimonialsCache() {
	testimonialsCache = null;
}
