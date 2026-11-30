/** Keep the brand and primary navigation connected during page scrolling. */
( function () {
	'use strict';

	const header = document.querySelector( '#masthead' );
	if ( ! header ) {
		return;
	}

	const compactThreshold = 80;
	let updateQueued = false;

	function updateHeader() {
		header.classList.toggle( 'site-header--compact', window.scrollY > compactThreshold );
		updateQueued = false;
	}

	window.addEventListener( 'scroll', function () {
		if ( ! updateQueued ) {
			updateQueued = true;
			window.requestAnimationFrame( updateHeader );
		}
	}, { passive: true } );

	window.addEventListener( 'pageshow', updateHeader );
	updateHeader();
}() );
