import { __ } from '@wordpress/i18n';
import { useState, useEffect, useCallback } from '@wordpress/element';
import { fetchTestimonials } from '../api';
import TestimonialSpinner from './TestimonialSpinner';

function TestimonialSlide( { item } ) {
	const quote = item.content?.rendered
		? item.content.rendered.replace( /<[^>]+>/g, '' )
		: '';

	return (
		<blockquote className="brew-bean-testimonials__slide">
			{ item.featured_image_url && (
				<div className="brew-bean-testimonials__avatar">
					<img
						src={ item.featured_image_url }
						alt={ item.title?.rendered || '' }
					/>
				</div>
			) }
			<p className="brew-bean-testimonials__quote">
				&ldquo;{ quote }&rdquo;
			</p>
			<footer className="brew-bean-testimonials__author">
				<cite
					dangerouslySetInnerHTML={ {
						__html: item.title?.rendered || '',
					} }
				/>
				{ item.bb_author_role && (
					<span className="brew-bean-testimonials__role">
						{ item.bb_author_role }
					</span>
				) }
			</footer>
		</blockquote>
	);
}

export default function TestimonialsSlider( {
	autoplay = true,
	autoplaySpeed = 6,
	isEditor = false,
} ) {
	const [ items, setItems ] = useState( [] );
	const [ activeIndex, setActiveIndex ] = useState( 0 );
	const [ loading, setLoading ] = useState( true );
	const [ error, setError ] = useState( null );

	useEffect( () => {
		let cancelled = false;

		async function load() {
			setLoading( true );
			setError( null );
			try {
				const data = await fetchTestimonials();
				if ( ! cancelled ) {
					setItems( data );
					setActiveIndex( 0 );
					setLoading( false );
				}
			} catch ( err ) {
				if ( ! cancelled ) {
					setError( err.message );
					setLoading( false );
				}
			}
		}

		load();
		return () => {
			cancelled = true;
		};
	}, [] );

	const goTo = useCallback(
		( index ) => {
			if ( ! items.length ) {
				return;
			}
			const next = ( index + items.length ) % items.length;
			setActiveIndex( next );
		},
		[ items.length ]
	);

	const goPrev = useCallback( () => goTo( activeIndex - 1 ), [ activeIndex, goTo ] );
	const goNext = useCallback( () => goTo( activeIndex + 1 ), [ activeIndex, goTo ] );

	useEffect( () => {
		if ( ! autoplay || items.length <= 1 || isEditor ) {
			return;
		}

		const interval = window.setInterval(
			goNext,
			Math.max( autoplaySpeed, 3 ) * 1000
		);

		return () => window.clearInterval( interval );
	}, [ autoplay, autoplaySpeed, items.length, isEditor, goNext ] );

	if ( loading ) {
		return (
			<div
				className={ `brew-bean-testimonials__slider brew-bean-testimonials__slider--loading${
					isEditor ? ' brew-bean-testimonials__slider--editor' : ''
				}` }
			>
				<TestimonialSpinner />
			</div>
		);
	}

	if ( error ) {
		return (
			<p className="brew-bean-testimonials__status brew-bean-testimonials__status--error">
				{ error }
			</p>
		);
	}

	if ( ! items.length ) {
		return (
			<p className="brew-bean-testimonials__empty">
				{ __( 'No testimonials yet. Add them under Testimonials in the admin.', 'brew-bean' ) }
			</p>
		);
	}

	return (
		<div
			className={ `brew-bean-testimonials__slider${
				isEditor ? ' brew-bean-testimonials__slider--editor' : ''
			}` }
		>
			<div
				className="brew-bean-testimonials__viewport"
				aria-live="polite"
				aria-atomic="true"
			>
				<div
					className="brew-bean-testimonials__track"
					style={ {
						transform: `translateX(-${ activeIndex * 100 }%)`,
					} }
				>
					{ items.map( ( item ) => (
						<div
							key={ item.id }
							className="brew-bean-testimonials__slide-wrap"
							aria-hidden={ items[ activeIndex ]?.id !== item.id }
						>
							<TestimonialSlide item={ item } />
						</div>
					) ) }
				</div>
			</div>

			{ items.length > 1 && (
				<>
					<button
						type="button"
						className="brew-bean-testimonials__nav brew-bean-testimonials__nav--prev"
						onClick={ goPrev }
						aria-label={ __( 'Previous testimonial', 'brew-bean' ) }
					>
						<span aria-hidden="true">&#8592;</span>
					</button>
					<button
						type="button"
						className="brew-bean-testimonials__nav brew-bean-testimonials__nav--next"
						onClick={ goNext }
						aria-label={ __( 'Next testimonial', 'brew-bean' ) }
					>
						<span aria-hidden="true">&#8594;</span>
					</button>

					<div
						className="brew-bean-testimonials__dots"
						role="tablist"
						aria-label={ __( 'Testimonial slides', 'brew-bean' ) }
					>
						{ items.map( ( item, index ) => (
							<button
								key={ item.id }
								type="button"
								role="tab"
								className={
									'brew-bean-testimonials__dot' +
									( index === activeIndex ? ' is-active' : '' )
								}
								aria-selected={ index === activeIndex }
								aria-label={ `${ __( 'Go to testimonial', 'brew-bean' ) } ${ index + 1 }` }
								onClick={ () => goTo( index ) }
							/>
						) ) }
					</div>
				</>
			) }
		</div>
	);
}
