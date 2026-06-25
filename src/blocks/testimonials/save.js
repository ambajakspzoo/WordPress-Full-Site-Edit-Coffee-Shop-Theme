import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function save( { attributes } ) {
	const { title, autoplay, autoplaySpeed } = attributes;
	const blockProps = useBlockProps.save( {
		className: 'brew-bean-testimonials',
		'data-autoplay': autoplay ? 'true' : 'false',
		'data-autoplay-speed': autoplaySpeed || 6,
	} );

	return (
		<div { ...blockProps }>
			{ title && (
				<RichText.Content
					tagName="h2"
					className="brew-bean-testimonials__title"
					value={ title }
				/>
			) }
			<div className="brew-bean-testimonials__mount" />
		</div>
	);
}
