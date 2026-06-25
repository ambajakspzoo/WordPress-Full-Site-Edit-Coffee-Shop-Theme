import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function save( { attributes } ) {
	const { title, images, columns } = attributes;
	const blockProps = useBlockProps.save( { className: 'brew-bean-gallery' } );

	if ( ! images?.length ) {
		return null;
	}

	return (
		<div { ...blockProps }>
			{ title && (
				<RichText.Content
					tagName="h2"
					className="brew-bean-gallery__title"
					value={ title }
				/>
			) }
			<div
				className={ `brew-bean-gallery__grid brew-bean-gallery__grid--cols-${ columns }` }
			>
				{ images.map( ( image, index ) => (
					<figure
						key={ image.id || index }
						className="brew-bean-gallery__figure"
					>
						<img src={ image.url } alt={ image.alt } />
					</figure>
				) ) }
			</div>
		</div>
	);
}
