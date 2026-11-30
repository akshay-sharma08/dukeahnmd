<?php
/**
 * Native accessibility controls matching the reference site's launcher.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="accessibility-widget" data-accessibility-widget>
	<div class="accessibility-panel" id="accessibility-panel" data-accessibility-panel hidden>
		<h2>Accessibility</h2>
		<div class="accessibility-options">
			<button type="button" data-accessibility-action="text-down">Decrease text</button>
			<button type="button" data-accessibility-action="text-up">Increase text</button>
			<button type="button" data-accessibility-action="grayscale" aria-pressed="false">Grayscale</button>
			<button type="button" data-accessibility-action="contrast" aria-pressed="false">High contrast</button>
			<button type="button" data-accessibility-action="light" aria-pressed="false">Light background</button>
			<button type="button" data-accessibility-action="underline" aria-pressed="false">Underline links</button>
			<button type="button" data-accessibility-action="readable" aria-pressed="false">Readable font</button>
			<button type="button" data-accessibility-action="reset">Reset</button>
		</div>
	</div>
	<button class="accessibility-launcher" type="button" aria-label="Accessibility options" aria-expanded="false" aria-controls="accessibility-panel" data-accessibility-toggle>
		<svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="13"/><circle cx="16" cy="9" r="2"/><path d="M8 13h16M16 12v6m0 0-5 9m5-9 5 9m-5-9-5-3m5 3 5-3"/></svg>
	</button>
</div>
