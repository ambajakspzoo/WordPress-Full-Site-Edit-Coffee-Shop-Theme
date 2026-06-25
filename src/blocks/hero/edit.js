import { __ } from '@wordpress/i18n';
import { useBlockProps, RichText, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const { title, tagline, ctaText, ctaUrl } = attributes;
	const blockProps = useBlockProps( { className: 'brew-bean-hero' } );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Button', 'brew-bean' ) }>
					<TextControl
						label={ __( 'Button URL', 'brew-bean' ) }
						value={ ctaUrl }
						onChange={ ( value ) => setAttributes( { ctaUrl: value } ) }
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<div className="brew-bean-hero__inner">
					<RichText
						tagName="h1"
						className="brew-bean-hero__title"
						value={ title }
						onChange={ ( value ) => setAttributes( { title: value } ) }
						placeholder={ __( 'Coffee shop name', 'brew-bean' ) }
					/>
					<RichText
						tagName="p"
						className="brew-bean-hero__tagline"
						value={ tagline }
						onChange={ ( value ) => setAttributes( { tagline: value } ) }
						placeholder={ __( 'Your tagline', 'brew-bean' ) }
					/>
					<RichText
						tagName="span"
						className="brew-bean-hero__cta"
						value={ ctaText }
						onChange={ ( value ) => setAttributes( { ctaText: value } ) }
						placeholder={ __( 'Button text', 'brew-bean' ) }
						withoutInteractiveFormatting
					/>
				</div>
			</div>
		</>
	);
}
