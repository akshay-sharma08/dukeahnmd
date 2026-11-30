/** Keep the brand and primary navigation connected during page scrolling. */
( function () {
	'use strict';

	const header = document.querySelector( '#masthead' );
	const brand = header && header.querySelector( '.site-header__brand-row' );
	const contact = header && header.querySelector( '.contact-strip' );
	const navigation = header && header.querySelector( '.primary-navigation' );

	if ( ! header || ! brand || ! contact || ! navigation ) {
		return;
	}

	const desktopViewport = window.matchMedia( '(min-width: 768px)' );
	const brandHeight = parseFloat( window.getComputedStyle( header ).getPropertyValue( '--header-brand-height' ) );
	// Collapse after the logo's reserved space has scrolled out of view.
	const compactThreshold = brandHeight + 24;
	const expandedThreshold = brandHeight;
	let compact = header.classList.contains( 'site-header--compact' );
	let updateQueued = false;

	function updateHeader() {
		updateQueued = false;
		const scrollPosition = Math.max( 0, window.scrollY );
		const nextCompact = desktopViewport.matches && ( compact ? scrollPosition > expandedThreshold : scrollPosition > compactThreshold );

		if ( nextCompact !== compact ) {
			compact = nextCompact;
			brand.inert = compact;
			header.classList.toggle( 'site-header--compact', compact );
		}
	}

	function queueUpdate() {
		if ( ! updateQueued ) {
			updateQueued = true;
			window.requestAnimationFrame( updateHeader );
		}
	}

	function syncHeaderSize() {
		if ( desktopViewport.matches ) {
			// Keep the page's flow height constant while the logo row animates.
			// Otherwise scroll anchoring changes scrollY and retriggers the collapse.
			const height = contact.getBoundingClientRect().height + brandHeight + navigation.getBoundingClientRect().height;
			header.style.setProperty( '--header-expanded-height', height + 'px' );
		} else {
			header.style.removeProperty( '--header-expanded-height' );
		}

		queueUpdate();
	}

	window.addEventListener( 'scroll', queueUpdate, { passive: true } );
	window.addEventListener( 'resize', syncHeaderSize, { passive: true } );
	window.addEventListener( 'pageshow', syncHeaderSize );
	desktopViewport.addEventListener( 'change', syncHeaderSize );

	if ( 'ResizeObserver' in window ) {
		const sizeObserver = new ResizeObserver( syncHeaderSize );
		sizeObserver.observe( contact );
		sizeObserver.observe( navigation );
	}

	brand.inert = compact;
	syncHeaderSize();
	updateHeader();
}() );
