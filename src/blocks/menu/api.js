/**
 * Menu REST client with in-memory cache per category.
 */

const categoryCache = new Map();
const itemsCache = new Map();

function getConfig() {
	if ( window.wpApiSettings ) {
		return {
			apiUrl: window.wpApiSettings.root,
			nonce: window.wpApiSettings.nonce || '',
		};
	}

	return (
		window.brewBeanMenu || {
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
		throw new Error( `Menu API error: ${ response.status }` );
	}

	return response.json();
}

/**
 * Fetch all menu categories (cached).
 *
 * @return {Promise<Array>} Category terms.
 */
export async function fetchCategories() {
	if ( categoryCache.has( 'all' ) ) {
		return categoryCache.get( 'all' );
	}

	const terms = await apiFetch(
		'wp/v2/bb_menu_category?per_page=100&orderby=name&order=asc'
	);
	categoryCache.set( 'all', terms );
	return terms;
}

/**
 * Fetch menu items for a category (cached by term ID).
 *
 * @param {number} categoryId Term ID.
 * @return {Promise<Array>} Menu items.
 */
export async function fetchMenuItemsByCategory( categoryId ) {
	if ( itemsCache.has( categoryId ) ) {
		return itemsCache.get( categoryId );
	}

	const items = await apiFetch(
		`wp/v2/bb_menu_item?bb_menu_category=${ categoryId }&per_page=100&orderby=menu_order&order=asc`
	);
	itemsCache.set( categoryId, items );
	return items;
}

/**
 * Clear cache (useful in editor when content changes).
 */
export function clearMenuCache() {
	categoryCache.clear();
	itemsCache.clear();
}

/**
 * Check if items for a category are already cached.
 *
 * @param {number} categoryId Term ID.
 * @return {boolean}
 */
export function hasCachedItems( categoryId ) {
	return itemsCache.has( categoryId );
}
