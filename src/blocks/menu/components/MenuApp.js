import { __ } from '@wordpress/i18n';
import { useState, useEffect } from '@wordpress/element';
import {
	fetchCategories,
	fetchMenuItemsByCategory,
	hasCachedItems,
} from '../api';
import MenuSpinner from './MenuSpinner';

function MenuItemCard( { item } ) {
	const description = item.excerpt?.rendered
		? item.excerpt.rendered.replace( /<[^>]+>/g, '' )
		: item.content?.rendered
			? item.content.rendered.replace( /<[^>]+>/g, '' )
			: '';

	return (
		<article className="brew-bean-menu__item">
			{ item.featured_image_url && (
				<div className="brew-bean-menu__photo">
					<img src={ item.featured_image_url } alt={ item.title?.rendered || '' } />
				</div>
			) }
			<div className="brew-bean-menu__item-header">
				<h3
					className="brew-bean-menu__item-name"
					dangerouslySetInnerHTML={ { __html: item.title?.rendered || '' } }
				/>
				{ item.bb_price && (
					<span className="brew-bean-menu__item-price">{ item.bb_price }</span>
				) }
			</div>
			{ description && (
				<p className="brew-bean-menu__item-description">{ description }</p>
			) }
		</article>
	);
}

export default function MenuApp( { initialCategory, columns, isEditor = false } ) {
	const [ categories, setCategories ] = useState( [] );
	const [ activeSlug, setActiveSlug ] = useState( initialCategory || 'coffee' );
	const [ items, setItems ] = useState( [] );
	const [ categoriesLoading, setCategoriesLoading ] = useState( true );
	const [ itemsLoading, setItemsLoading ] = useState( true );
	const [ error, setError ] = useState( null );

	useEffect( () => {
		setActiveSlug( initialCategory || 'coffee' );
	}, [ initialCategory ] );

	useEffect( () => {
		let cancelled = false;

		async function loadCategories() {
			setCategoriesLoading( true );
			setError( null );
			try {
				const terms = await fetchCategories();
				if ( ! cancelled ) {
					setCategories( terms );
					setCategoriesLoading( false );
				}
			} catch ( err ) {
				if ( ! cancelled ) {
					setError( err.message );
					setCategoriesLoading( false );
					setItemsLoading( false );
				}
			}
		}

		loadCategories();
		return () => {
			cancelled = true;
		};
	}, [] );

	useEffect( () => {
		if ( ! categories.length ) {
			return;
		}

		let cancelled = false;
		const term =
			categories.find( ( t ) => t.slug === activeSlug ) || categories[ 0 ];

		if ( ! term ) {
			setItemsLoading( false );
			return;
		}

		const isCached = hasCachedItems( term.id );

		async function loadItems() {
			if ( ! isCached ) {
				setItemsLoading( true );
			}
			setError( null );
			try {
				const data = await fetchMenuItemsByCategory( term.id );
				if ( ! cancelled ) {
					setItems( data );
					setItemsLoading( false );
				}
			} catch ( err ) {
				if ( ! cancelled ) {
					setError( err.message );
					setItemsLoading( false );
				}
			}
		}

		loadItems();
		return () => {
			cancelled = true;
		};
	}, [ categories, activeSlug ] );

	const colsClass = `brew-bean-menu__items--cols-${ columns || 2 }`;

	if ( categoriesLoading ) {
		return (
			<div
				className={ `brew-bean-menu__app brew-bean-menu__app--loading${
					isEditor ? ' brew-bean-menu__app--editor' : ''
				}` }
			>
				<MenuSpinner label={ __( 'Loading menu…', 'brew-bean' ) } />
			</div>
		);
	}

	return (
		<div className={ `brew-bean-menu__app${ isEditor ? ' brew-bean-menu__app--editor' : '' }` }>
			{ categories.length > 0 && (
				<nav className="brew-bean-menu__filters" aria-label={ __( 'Menu categories', 'brew-bean' ) }>
					{ categories.map( ( term ) => (
						<button
							key={ term.id }
							type="button"
							className={
								'brew-bean-menu__filter' +
								( activeSlug === term.slug ? ' is-active' : '' )
							}
							onClick={ () => setActiveSlug( term.slug ) }
							disabled={ itemsLoading && activeSlug === term.slug }
						>
							{ term.name }
						</button>
					) ) }
				</nav>
			) }

			<div className="brew-bean-menu__items-panel">
				{ itemsLoading && (
					<MenuSpinner label={ __( 'Loading items…', 'brew-bean' ) } />
				) }

				{ error && ! itemsLoading && (
					<p className="brew-bean-menu__status brew-bean-menu__status--error">{ error }</p>
				) }

				{ ! itemsLoading && ! error && (
					<div className={ `brew-bean-menu__items ${ colsClass }` }>
						{ items.length === 0 ? (
							<p className="brew-bean-menu__empty">
								{ __( 'No items in this category yet.', 'brew-bean' ) }
							</p>
						) : (
							items.map( ( item ) => (
								<MenuItemCard key={ item.id } item={ item } />
							) )
						) }
					</div>
				) }
			</div>
		</div>
	);
}
