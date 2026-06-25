import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function save( { attributes } ) {
	const { weekdayHours, saturdayHours, sundayHours } = attributes;
	const blockProps = useBlockProps.save( { className: 'brew-bean-hours' } );

	return (
		<div { ...blockProps }>
			<RichText.Content
				tagName="p"
				className="brew-bean-hours__row"
				value={ weekdayHours }
			/>
			<RichText.Content
				tagName="p"
				className="brew-bean-hours__row"
				value={ saturdayHours }
			/>
			<RichText.Content
				tagName="p"
				className="brew-bean-hours__row"
				value={ sundayHours }
			/>
		</div>
	);
}
