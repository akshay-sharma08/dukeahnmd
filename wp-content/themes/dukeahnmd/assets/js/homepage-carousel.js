/**
 * Accessible homepage carousel with manual controls and automatic rotation.
 */
( function () {
	'use strict';

	const carousels = document.querySelectorAll( '[data-home-carousel]' );

	carousels.forEach( function ( carousel ) {
		const slides = Array.from( carousel.querySelectorAll( '[data-carousel-slide]' ) );
		const controls = carousel.querySelector( '.home-carousel__controls' );
		const indicators = controls ? Array.from( controls.querySelectorAll( '[data-carousel-indicator]' ) ) : [];
		const reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
		let activeIndex = slides.findIndex( function ( slide ) { return slide.classList.contains( 'is-active' ); } );
		let pointerInside = false;
		let focusInside = false;
		let timer = null;

		if ( ! slides.length || slides.length !== indicators.length || ! controls ) {
			return;
		}

		if ( activeIndex < 0 ) {
			activeIndex = 0;
		}

		function stopRotation() {
			if ( timer ) {
				window.clearInterval( timer );
				timer = null;
			}
		}

		function startRotation() {
			stopRotation();

			if ( pointerInside || focusInside || document.hidden || reducedMotion.matches ) {
				return;
			}

			timer = window.setInterval( function () {
				showSlide( ( activeIndex + 1 ) % slides.length );
			}, 5000 );
		}

		function showSlide( index ) {
			activeIndex = index;

			slides.forEach( function ( slide, slideIndex ) {
				const isCurrent = slideIndex === activeIndex;
				slide.classList.toggle( 'is-active', isCurrent );
				slide.setAttribute( 'aria-hidden', String( ! isCurrent ) );
				slide.inert = ! isCurrent;
				indicators[ slideIndex ].setAttribute( 'aria-pressed', String( isCurrent ) );
			} );
		}

		indicators.forEach( function ( indicator, index ) {
			indicator.addEventListener( 'click', function () {
				showSlide( index );
				startRotation();
			} );
		} );

		controls.addEventListener( 'keydown', function ( event ) {
			const currentIndex = indicators.indexOf( document.activeElement );
			let nextIndex = currentIndex;

			if ( 'ArrowRight' === event.key ) {
				nextIndex = ( currentIndex + 1 ) % indicators.length;
			} else if ( 'ArrowLeft' === event.key ) {
				nextIndex = ( currentIndex - 1 + indicators.length ) % indicators.length;
			} else {
				return;
			}

			event.preventDefault();
			indicators[ nextIndex ].focus();
			showSlide( nextIndex );
		} );

		carousel.addEventListener( 'pointerenter', function () {
			pointerInside = true;
			stopRotation();
		} );

		carousel.addEventListener( 'pointerleave', function () {
			pointerInside = false;
			startRotation();
		} );

		carousel.addEventListener( 'focusin', function () {
			focusInside = true;
			stopRotation();
		} );

		carousel.addEventListener( 'focusout', function ( event ) {
			if ( ! carousel.contains( event.relatedTarget ) ) {
				focusInside = false;
				startRotation();
			}
		} );

		document.addEventListener( 'visibilitychange', function () {
			if ( document.hidden ) {
				stopRotation();
			} else {
				startRotation();
			}
		} );

		reducedMotion.addEventListener( 'change', function () {
			startRotation();
		} );

		controls.hidden = false;
		showSlide( activeIndex );
		startRotation();
	} );
}() );
