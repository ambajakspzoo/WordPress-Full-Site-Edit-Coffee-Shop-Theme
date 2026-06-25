import { __ } from '@wordpress/i18n';

export default function TestimonialSpinner() {
	return (
		<div
			className="brew-bean-testimonials__spinner-wrap"
			role="status"
			aria-live="polite"
			aria-busy="true"
		>
			<span className="brew-bean-testimonials__spinner" aria-hidden="true" />
			<span className="brew-bean-testimonials__spinner-label">
				{ __( 'Loading testimonials…', 'brew-bean' ) }
			</span>
		</div>
	);
}
