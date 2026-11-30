<?php
/**
 * Two-column Office Info content.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$content = isset( $args['content'] ) && is_array( $args['content'] ) ? $args['content'] : array();
?>
<div class="office-info-grid">
	<div class="office-info-column office-info-column--location">
		<section class="office-info-section office-info-section--appointment">
			<h2><?php echo esc_html( $content['appointment_heading'] ); ?></h2>
			<p><?php echo esc_html( $content['appointment_label'] ); ?> <a href="tel:+15625832250"><?php echo esc_html( $content['phone'] ); ?></a></p>
		</section>

		<section class="office-info-section">
			<h2><?php echo esc_html( $content['nearby_heading'] ); ?></h2>
			<ul class="office-info-list office-info-list--check">
				<?php foreach ( $content['nearby'] as $place ) : ?>
					<li><?php echo esc_html( $place ); ?></li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="office-info-section office-info-section--location">
			<h2><?php echo esc_html( $content['location_heading'] ); ?></h2>
			<address>
				<?php foreach ( $content['address'] as $line ) : ?>
					<span><?php echo esc_html( $line ); ?></span>
				<?php endforeach; ?>
				<span>Ph: <a href="tel:+15625832250"><?php echo esc_html( $content['phone'] ); ?></a></span>
				<span>Fax: <?php echo esc_html( $content['fax'] ); ?></span>
			</address>
			<iframe class="office-map" src="<?php echo esc_url( $content['map_embed_url'] ); ?>" title="Map showing the Duke Ahn, M.D. office at 3700 Katella Avenue, Suite C, Los Alamitos, California" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		</section>
	</div>

	<div class="office-info-column office-info-column--visitors">
		<section class="office-info-section">
			<h2><?php echo esc_html( $content['bring_heading'] ); ?></h2>
			<ul class="office-info-list office-info-list--documents">
				<?php foreach ( $content['documents'] as $document ) : ?>
					<li><a href="<?php echo esc_url( get_theme_file_uri( '/assets/documents/' . $document['file'] ) ); ?>"><?php echo esc_html( $document['label'] ); ?></a></li>
				<?php endforeach; ?>
				<?php foreach ( $content['other_items'] as $item ) : ?>
					<li><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="office-info-section office-info-section--after-hours">
			<h2><?php echo esc_html( $content['after_hours_heading'] ); ?></h2>
			<p><?php echo esc_html( $content['after_hours'] ); ?><br><strong><?php esc_html_e( 'please call:', 'dukeahnmd' ); ?> <a href="tel:+15625832250"><?php echo esc_html( $content['phone'] ); ?></a></strong></p>
		</section>

		<section class="office-info-section office-info-section--languages">
			<h2><?php echo esc_html( $content['languages_heading'] ); ?></h2>
			<ul class="office-info-list office-info-list--inline">
				<?php foreach ( $content['languages'] as $language ) : ?>
					<li><?php echo esc_html( $language ); ?></li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="office-info-section office-info-section--exchanges">
			<h2><?php echo esc_html( $content['exchange_heading'] ); ?></h2>
			<ul class="office-info-list office-info-list--inline">
				<?php foreach ( $content['exchanges'] as $exchange ) : ?>
					<li><?php echo esc_html( $exchange ); ?></li>
				<?php endforeach; ?>
			</ul>
		</section>
	</div>
</div>
