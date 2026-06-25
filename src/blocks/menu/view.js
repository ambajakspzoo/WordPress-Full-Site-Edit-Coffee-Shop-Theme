import { createRoot } from '@wordpress/element';
import domReady from '@wordpress/dom-ready';
import MenuApp from './components/MenuApp';

function mountMenuBlocks() {
	const blocks = document.querySelectorAll( '.wp-block-brew-bean-menu' );

	blocks.forEach( ( block ) => {
		const mount = block.querySelector( '.brew-bean-menu__mount' );
		if ( ! mount || mount.dataset.mounted ) {
			return;
		}

		mount.dataset.mounted = 'true';

		const initialCategory = block.dataset.initialCategory || 'coffee';
		const columns = parseInt( block.dataset.columns, 10 ) || 2;

		const root = createRoot( mount );
		root.render(
			<MenuApp initialCategory={ initialCategory } columns={ columns } />
		);
	} );
}

domReady( mountMenuBlocks );
