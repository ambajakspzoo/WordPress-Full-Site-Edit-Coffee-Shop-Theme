import { __ } from '@wordpress/i18n';
import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function Edit( { attributes, setAttributes } ) {
	const { weekdayHours, saturdayHours, sundayHours } = attributes;
	const blockProps = useBlockProps( { className: 'brew-bean-hours' } );

	return (
		<div { ...blockProps }>
			<RichText
				tagName="p"
				className="brew-bean-hours__row"
				value={ weekdayHours }
				onChange={ ( value ) => setAttributes( { weekdayHours: value } ) }
				placeholder={ __( 'Weekday hours', 'brew-bean' ) }
			/>
			<RichText
				tagName="p"
				className="brew-bean-hours__row"
				value={ saturdayHours }
				onChange={ ( value ) => setAttributes( { saturdayHours: value } ) }
				placeholder={ __( 'Saturday hours', 'brew-bean' ) }
			/>
			<RichText
				tagName="p"
				className="brew-bean-hours__row"
				value={ sundayHours }
				onChange={ ( value ) => setAttributes( { sundayHours: value } ) }
				placeholder={ __( 'Sunday hours', 'brew-bean' ) }
			/>
		</div>
	);
}
