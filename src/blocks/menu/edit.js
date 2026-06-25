import { __ } from '@wordpress/i18n';
import { useBlockProps, RichText, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl } from '@wordpress/components';
import { useState, useEffect } from '@wordpress/element';
import MenuApp from './components/MenuApp';
import { fetchCategories, clearMenuCache } from './api';

export default function Edit( { attributes, setAttributes } ) {
	const { title, intro, initialCategory, columns } = attributes;
	const [ categoryOptions, setCategoryOptions ] = useState( [] );
	const blockProps = useBlockProps( { className: 'brew-bean-menu' } );

	useEffect( () => {
		clearMenuCache();
		fetchCategories()
			.then( ( terms ) => {
				setCategoryOptions(
					terms.map( ( term ) => ( {
						label: term.name,
						value: term.slug,
					} ) )
				);
			} )
			.catch( () => setCategoryOptions( [] ) );
	}, [] );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Menu settings', 'brew-bean' ) }>
					<SelectControl
						label={ __( 'Initial category', 'brew-bean' ) }
						help={ __(
							'Category shown first when visitors open the menu.',
							'brew-bean'
						) }
						value={ initialCategory }
						options={
							categoryOptions.length
								? categoryOptions
								: [ { label: __( 'Coffee', 'brew-bean' ), value: 'coffee' } ]
						}
						onChange={ ( value ) =>
							setAttributes( { initialCategory: value } )
						}
					/>
					<RangeControl
						label={ __( 'Columns', 'brew-bean' ) }
						value={ columns }
						onChange={ ( value ) => setAttributes( { columns: value } ) }
						min={ 1 }
						max={ 3 }
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<RichText
					tagName="h2"
					className="brew-bean-menu__title"
					value={ title }
					onChange={ ( value ) => setAttributes( { title: value } ) }
					placeholder={ __( 'Menu title', 'brew-bean' ) }
				/>
				<RichText
					tagName="p"
					className="brew-bean-menu__intro"
					value={ intro }
					onChange={ ( value ) => setAttributes( { intro: value } ) }
					placeholder={ __( 'Short intro text', 'brew-bean' ) }
				/>
				<MenuApp
					initialCategory={ initialCategory }
					columns={ columns }
					isEditor
				/>
			</div>
		</>
	);
}
