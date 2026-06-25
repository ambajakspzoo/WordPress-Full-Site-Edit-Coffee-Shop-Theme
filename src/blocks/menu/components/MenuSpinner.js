import { __ } from '@wordpress/i18n';

export default function MenuSpinner( { label } ) {
	return (
		<div
			className="brew-bean-menu__spinner-wrap"
			role="status"
			aria-live="polite"
			aria-busy="true"
		>
			<span className="brew-bean-menu__spinner" aria-hidden="true" />
			{ label && (
				<span className="brew-bean-menu__spinner-label">{ label }</span>
			) }
		</div>
	);
}
