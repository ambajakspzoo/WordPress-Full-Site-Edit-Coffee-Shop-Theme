import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	RichText,
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl, Button } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const { title, images, columns } = attributes;
	const blockProps = useBlockProps( { className: 'brew-bean-gallery' } );

	const onSelectImages = ( media ) => {
		setAttributes( {
			images: media.map( ( item ) => ( {
				id: item.id,
				url: item.url,
				alt: item.alt || '',
			} ) ),
		} );
	};

	const removeImage = ( index ) => {
		setAttributes( {
			images: images.filter( ( _, i ) => i !== index ),
		} );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Layout', 'brew-bean' ) }>
					<RangeControl
						label={ __( 'Columns', 'brew-bean' ) }
						value={ columns }
						onChange={ ( value ) =>
							setAttributes( { columns: value } )
						}
						min={ 2 }
						max={ 4 }
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<RichText
					tagName="h2"
					className="brew-bean-gallery__title"
					value={ title }
					onChange={ ( value ) => setAttributes( { title: value } ) }
					placeholder={ __( 'Gallery title', 'brew-bean' ) }
				/>

				<div
					className={ `brew-bean-gallery__grid brew-bean-gallery__grid--cols-${ columns }` }
				>
					{ images.map( ( image, index ) => (
						<figure
							key={ image.id || index }
							className="brew-bean-gallery__figure"
						>
							<img src={ image.url } alt={ image.alt } />
							<Button
								variant="secondary"
								isDestructive
								onClick={ () => removeImage( index ) }
								className="brew-bean-gallery__remove"
							>
								{ __( 'Remove', 'brew-bean' ) }
							</Button>
						</figure>
					) ) }
				</div>

				<MediaUploadCheck>
					<MediaUpload
						onSelect={ onSelectImages }
						allowedTypes={ [ 'image' ] }
						multiple
						gallery
						value={ images.map( ( img ) => img.id ) }
						render={ ( { open } ) => (
							<Button variant="primary" onClick={ open }>
								{ images.length
									? __( 'Edit gallery', 'brew-bean' )
									: __( 'Add photos', 'brew-bean' ) }
							</Button>
						) }
					/>
				</MediaUploadCheck>
			</div>
		</>
	);
}
