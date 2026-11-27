/**
 * Accessible mobile menu. Without JavaScript, all menu links stay visible.
 */
( function () {
	'use strict';

	const navigation = document.querySelector( '[data-navigation]' );

	if ( ! navigation ) {
		return;
	}

	const toggle = navigation.querySelector( '.menu-toggle' );
	const menu = navigation.querySelector( '#primary-menu' );
	const mobileViewport = window.matchMedia( '(max-width: 47.999rem)' );

	if ( ! toggle || ! menu ) {
		return;
	}

	function setExpanded( expanded ) {
		toggle.setAttribute( 'aria-expanded', String( expanded ) );
		menu.hidden = ! expanded;
	}

	function syncViewport() {
		const activeElement = document.activeElement;

		toggle.hidden = ! mobileViewport.matches;
		setExpanded( ! mobileViewport.matches );

		if ( mobileViewport.matches && menu.contains( activeElement ) ) {
			toggle.focus();
		} else if ( ! mobileViewport.matches && activeElement === toggle ) {
			const firstLink = menu.querySelector( 'a' );

			if ( firstLink ) {
				firstLink.focus();
			}
		}
	}

	toggle.addEventListener( 'click', function () {
		setExpanded( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
	} );

	navigation.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' && mobileViewport.matches && ! menu.hidden ) {
			setExpanded( false );
			toggle.focus();
		}
	} );

	mobileViewport.addEventListener( 'change', syncViewport );
	syncViewport();
}() );
