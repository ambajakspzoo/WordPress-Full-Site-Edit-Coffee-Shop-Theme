import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	RichText,
	InspectorControls,
} from '@wordpress/block-editor';
import { PanelBody, ToggleControl, RangeControl } from '@wordpress/components';
import { useEffect } from '@wordpress/element';
import TestimonialsSlider from './components/TestimonialsSlider';
import { clearTestimonialsCache } from './api';

export default function Edit( { attributes, setAttributes } ) {
	const { title, autoplay, autoplaySpeed } = attributes;
	const blockProps = useBlockProps( { className: 'brew-bean-testimonials' } );

	useEffect( () => {
		clearTestimonialsCache();
	}, [] );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Slider settings', 'brew-bean' ) }>
					<ToggleControl
						label={ __( 'Autoplay', 'brew-bean' ) }
						checked={ autoplay }
						onChange={ ( value ) => setAttributes( { autoplay: value } ) }
					/>
					{ autoplay && (
						<RangeControl
							label={ __( 'Seconds per slide', 'brew-bean' ) }
							value={ autoplaySpeed }
							onChange={ ( value ) =>
								setAttributes( { autoplaySpeed: value } )
							}
							min={ 3 }
							max={ 15 }
						/>
					) }
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<RichText
					tagName="h2"
					className="brew-bean-testimonials__title"
					value={ title }
					onChange={ ( value ) => setAttributes( { title: value } ) }
					placeholder={ __( 'Section title', 'brew-bean' ) }
				/>
				<TestimonialsSlider
					autoplay={ autoplay }
					autoplaySpeed={ autoplaySpeed }
					isEditor
				/>
			</div>
		</>
	);
}
