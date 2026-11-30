/** Native accessibility preferences for the reference site's launcher. */
( function () {
	'use strict';

	const widget = document.querySelector( '[data-accessibility-widget]' );
	if ( ! widget ) {
		return;
	}

	const launcher = widget.querySelector( '[data-accessibility-toggle]' );
	const panel = widget.querySelector( '[data-accessibility-panel]' );
	const controls = Array.from( widget.querySelectorAll( '[data-accessibility-action]' ) );
	const storageKey = 'dukeahnmd-accessibility';
	let settings = { scale: 1, grayscale: false, contrast: false, light: false, underline: false, readable: false };

	try {
		const saved = window.localStorage.getItem( storageKey );
		if ( saved ) {
			settings = Object.assign( settings, JSON.parse( saved ) );
		}
	} catch ( error ) {
		// Keep the controls available when browser storage is disabled.
	}

	function applySettings() {
		const root = document.documentElement;
		root.style.setProperty( '--accessibility-scale', String( settings.scale ) );
		[ 'grayscale', 'contrast', 'light', 'underline', 'readable' ].forEach( function ( key ) {
			root.classList.toggle( 'accessibility-' + key, Boolean( settings[ key ] ) );
			const button = widget.querySelector( '[data-accessibility-action="' + key + '"]' );
			if ( button ) {
				button.setAttribute( 'aria-pressed', String( Boolean( settings[ key ] ) ) );
			}
		} );
		try {
			window.localStorage.setItem( storageKey, JSON.stringify( settings ) );
		} catch ( error ) {
			// Preferences last for this page view when storage is unavailable.
		}
	}

	launcher.addEventListener( 'click', function () {
		const expanded = launcher.getAttribute( 'aria-expanded' ) !== 'true';
		launcher.setAttribute( 'aria-expanded', String( expanded ) );
		panel.hidden = ! expanded;
		if ( expanded ) {
			panel.querySelector( 'button' ).focus();
		}
	} );

	controls.forEach( function (button) {
		button.addEventListener( 'click', function () {
			const action = button.getAttribute( 'data-accessibility-action' );
			if ( 'text-up' === action ) {
				settings.scale = Math.min( 1.4, settings.scale + 0.1 );
			} else if ( 'text-down' === action ) {
				settings.scale = Math.max( 0.8, settings.scale - 0.1 );
			} else if ( 'reset' === action ) {
				settings = { scale: 1, grayscale: false, contrast: false, light: false, underline: false, readable: false };
			} else {
				settings[ action ] = ! settings[ action ];
			}
			applySettings();
		} );
	} );

	widget.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key && ! panel.hidden ) {
			panel.hidden = true;
			launcher.setAttribute( 'aria-expanded', 'false' );
			launcher.focus();
		}
	} );

	applySettings();
}() );
