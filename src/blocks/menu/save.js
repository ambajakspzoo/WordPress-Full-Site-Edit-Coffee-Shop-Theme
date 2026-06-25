import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function save( { attributes } ) {
	const { title, intro, initialCategory, columns } = attributes;
	const blockProps = useBlockProps.save( {
		className: 'brew-bean-menu',
		'data-initial-category': initialCategory || 'coffee',
		'data-columns': columns || 2,
	} );

	return (
		<div { ...blockProps }>
			{ title && (
				<RichText.Content
					tagName="h2"
					className="brew-bean-menu__title"
					value={ title }
				/>
			) }
			{ intro && (
				<RichText.Content
					tagName="p"
					className="brew-bean-menu__intro"
					value={ intro }
				/>
			) }
			<div className="brew-bean-menu__mount" />
		</div>
	);
}
