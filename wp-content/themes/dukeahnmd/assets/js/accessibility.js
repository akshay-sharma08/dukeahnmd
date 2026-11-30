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
	const status = widget.querySelector( '[data-accessibility-status]' );
	const storageKey = 'dukeahnmd-accessibility';
	const defaults = { scale: 1, grayscale: false, contrast: false, negative: false, light: false, underline: false, readable: false };
	const toggleActions = [ 'grayscale', 'contrast', 'negative', 'light', 'underline', 'readable' ];
	const colorActions = [ 'contrast', 'negative', 'light' ];
	let settings = Object.assign( {}, defaults );

	try {
		const saved = window.localStorage.getItem( storageKey );
		if ( saved ) {
			const parsed = JSON.parse( saved );
			if ( parsed && typeof parsed === 'object' ) {
				if ( typeof parsed.scale === 'number' && Number.isFinite( parsed.scale ) ) {
					settings.scale = Math.max( 0.8, Math.min( 1.4, Math.round( parsed.scale * 10 ) / 10 ) );
				}
				toggleActions.forEach( function ( key ) {
					settings[ key ] = parsed[ key ] === true;
				} );
			}
		}
	} catch ( error ) {
		// Keep the controls available when browser storage is disabled.
	}

	function applySettings() {
		const root = document.documentElement;
		root.style.setProperty( '--accessibility-scale', String( settings.scale ) );
		toggleActions.forEach( function ( key ) {
			root.classList.toggle( 'accessibility-' + key, Boolean( settings[ key ] ) );
			const button = widget.querySelector( '[data-accessibility-action="' + key + '"]' );
			if ( button ) {
				button.setAttribute( 'aria-pressed', String( Boolean( settings[ key ] ) ) );
			}
		} );
		widget.querySelector( '[data-accessibility-action="text-up"]' ).disabled = settings.scale >= 1.4;
		widget.querySelector( '[data-accessibility-action="text-down"]' ).disabled = settings.scale <= 0.8;
		try {
			window.localStorage.setItem( storageKey, JSON.stringify( settings ) );
		} catch ( error ) {
			// Preferences last for this page view when storage is unavailable.
		}
	}

	function setExpanded( expanded ) {
		if ( ! expanded && panel.contains( document.activeElement ) ) {
			launcher.focus( { preventScroll: true } );
		}
		launcher.setAttribute( 'aria-expanded', String( expanded ) );
		panel.inert = ! expanded;
		panel.setAttribute( 'aria-hidden', String( ! expanded ) );
		widget.classList.toggle( 'accessibility-widget--open', expanded );
	}

	launcher.addEventListener( 'click', function () {
		const expanded = launcher.getAttribute( 'aria-expanded' ) !== 'true';
		setExpanded( expanded );
		if ( expanded ) {
			panel.querySelector( 'button:not(:disabled)' ).focus( { preventScroll: true } );
		}
	} );

	controls.forEach( function ( button ) {
		button.addEventListener( 'click', function () {
			const action = button.getAttribute( 'data-accessibility-action' );
			if ( 'text-up' === action ) {
				settings.scale = Math.min( 1.4, Math.round( ( settings.scale + 0.1 ) * 10 ) / 10 );
			} else if ( 'text-down' === action ) {
				settings.scale = Math.max( 0.8, Math.round( ( settings.scale - 0.1 ) * 10 ) / 10 );
			} else if ( 'reset' === action ) {
				settings = Object.assign( {}, defaults );
			} else if ( toggleActions.includes( action ) ) {
				settings[ action ] = ! settings[ action ];
				if ( settings[ action ] && colorActions.includes( action ) ) {
					colorActions.forEach( function ( key ) {
						if ( key !== action ) {
							settings[ key ] = false;
						}
					} );
				}
			}
			applySettings();
			if ( status && ( 'text-up' === action || 'text-down' === action || 'reset' === action ) ) {
				status.textContent = Math.round( settings.scale * 100 ) + '%';
			}
		} );
	} );

	widget.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key && launcher.getAttribute( 'aria-expanded' ) === 'true' ) {
			setExpanded( false );
			launcher.focus();
		}
	} );

	document.addEventListener( 'click', function ( event ) {
		if ( launcher.getAttribute( 'aria-expanded' ) === 'true' && ! widget.contains( event.target ) ) {
			setExpanded( false );
		}
	} );

	// Keep the panel rendered so CSS can animate both opening and closing.
	setExpanded( false );
	panel.hidden = false;
	applySettings();
}() );
