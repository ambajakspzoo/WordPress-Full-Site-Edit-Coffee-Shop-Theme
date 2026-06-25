import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function save( { attributes } ) {
	const { title, tagline, ctaText, ctaUrl } = attributes;
	const blockProps = useBlockProps.save( { className: 'brew-bean-hero' } );

	return (
		<div { ...blockProps }>
			<div className="brew-bean-hero__inner">
				<RichText.Content
					tagName="h1"
					className="brew-bean-hero__title"
					value={ title }
				/>
				<RichText.Content
					tagName="p"
					className="brew-bean-hero__tagline"
					value={ tagline }
				/>
				{ ctaText && (
					<a href={ ctaUrl || '#' } className="brew-bean-hero__cta">
						<RichText.Content tagName="span" value={ ctaText } />
					</a>
				) }
			</div>
		</div>
	);
}
