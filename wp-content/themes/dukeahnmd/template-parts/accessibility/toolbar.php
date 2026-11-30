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
	<div class="accessibility-panel" id="accessibility-panel" role="region" aria-labelledby="accessibility-title" data-accessibility-panel hidden>
		<h2 id="accessibility-title"><?php esc_html_e( 'Accessibility Tools', 'dukeahnmd' ); ?></h2>
		<div class="accessibility-options">
			<button type="button" data-accessibility-action="text-up"><svg viewBox="0 0 16 16" aria-hidden="true"><circle cx="6.5" cy="6.5" r="4.5"/><path d="m10 10 4 4M4 6.5h5M6.5 4v5"/></svg><span><?php esc_html_e( 'Increase Text', 'dukeahnmd' ); ?></span></button>
			<button type="button" data-accessibility-action="text-down"><svg viewBox="0 0 16 16" aria-hidden="true"><circle cx="6.5" cy="6.5" r="4.5"/><path d="m10 10 4 4M4 6.5h5"/></svg><span><?php esc_html_e( 'Decrease Text', 'dukeahnmd' ); ?></span></button>
			<button type="button" data-accessibility-action="grayscale" aria-pressed="false"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M2 2v12M5 2v12M8 2v12M11 2v12M14 2v12"/></svg><span><?php esc_html_e( 'Grayscale', 'dukeahnmd' ); ?></span></button>
			<button type="button" data-accessibility-action="contrast" aria-pressed="false"><svg viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="6"/><path d="M8 2a6 6 0 0 0 0 12Z" fill="currentColor"/></svg><span><?php esc_html_e( 'High Contrast', 'dukeahnmd' ); ?></span></button>
			<button type="button" data-accessibility-action="negative" aria-pressed="false"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M1 8s2.5-4.5 7-4.5S15 8 15 8s-2.5 4.5-7 4.5S1 8 1 8Z"/><circle cx="8" cy="8" r="2"/></svg><span><?php esc_html_e( 'Negative Contrast', 'dukeahnmd' ); ?></span></button>
			<button type="button" data-accessibility-action="light" aria-pressed="false"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M5 10a4 4 0 1 1 6 0l-1 2H6ZM6 14h4M8 3v3"/></svg><span><?php esc_html_e( 'Light Background', 'dukeahnmd' ); ?></span></button>
			<button type="button" data-accessibility-action="underline" aria-pressed="false"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="m6 10-1 1a3 3 0 0 1-4-4l3-3a3 3 0 0 1 4 0m0 2 1-1a3 3 0 0 1 4 4l-3 3a3 3 0 0 1-4 0M5 8l6 0"/></svg><span><?php esc_html_e( 'Links Underline', 'dukeahnmd' ); ?></span></button>
			<button type="button" data-accessibility-action="readable" aria-pressed="false"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="m2 14 6-12 6 12M4 10h8M1 14h4m6 0h4"/></svg><span><?php esc_html_e( 'Readable Font', 'dukeahnmd' ); ?></span></button>
			<button type="button" data-accessibility-action="reset"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 5a5.5 5.5 0 1 1-1 6M3 1v4h4"/></svg><span><?php esc_html_e( 'Reset', 'dukeahnmd' ); ?></span></button>
		</div>
		<p class="screen-reader-text" aria-live="polite" aria-atomic="true" data-accessibility-status></p>
	</div>
	<button class="accessibility-launcher" type="button" aria-label="Accessibility options" aria-expanded="false" aria-controls="accessibility-panel" data-accessibility-toggle>
		<svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="13"/><circle cx="16" cy="9" r="2"/><path d="M8 13h16M16 12v6m0 0-5 9m5-9 5 9m-5-9-5-3m5 3 5-3"/></svg>
	</button>
</div>
