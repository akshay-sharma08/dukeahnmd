<?php
/**
 * Reusable header container.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header id="masthead" class="site-header">
	<div class="site-header__content">
		<div class="contact-strip">
			<div class="container contact-strip__inner">
				<p class="contact-strip__identity"><strong>Duke Ahn, M.D.</strong> <span>(Board Certified in Orthopaedic Surgery)</span></p>
				<button class="contact-toggle" type="button" aria-label="Show office hours and phone" aria-expanded="false" aria-controls="header-contact-details"><span aria-hidden="true">⌄</span></button>
				<p class="contact-strip__details" id="header-contact-details"><span>Monday - Friday: 8:00 AM - 5:00 PM</span><a href="tel:+15625832250">(562) 583-2250</a></p>
			</div>
		</div>
		<div class="container site-header__brand-row">
			<?php get_template_part( 'template-parts/header/branding' ); ?>
		</div>
		<?php get_template_part( 'template-parts/header/navigation' ); ?>
	</div>
</header>
