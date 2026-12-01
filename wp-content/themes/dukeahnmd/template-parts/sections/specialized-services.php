<?php
/**
 * Medical and surgical services alongside patient education topics.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$content = isset( $args['content'] ) && is_array( $args['content'] ) ? $args['content'] : array();
?>
<div class="specialized-content-grid">
	<section class="specialized-content-column" aria-labelledby="medical-services-heading">
		<h2 id="medical-services-heading" class="specialized-content-heading"><?php esc_html_e( 'Medical and Surgical Services', 'dukeahnmd' ); ?></h2>
		<ul class="specialized-check-list specialized-service-list">
			<?php foreach ( $content['services'] as $service ) : ?>
				<li><a href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['label'] ); ?></a></li>
			<?php endforeach; ?>
			<li class="specialized-joint-group">
				<span><?php echo esc_html( $content['joint_heading'] ); ?></span>
				<ol>
					<?php foreach ( $content['joint_services'] as $joint_service ) : ?>
						<li><?php echo esc_html( $joint_service ); ?></li>
					<?php endforeach; ?>
				</ol>
			</li>
			<?php foreach ( $content['other_services'] as $service ) : ?>
				<li><?php echo esc_html( $service ); ?></li>
			<?php endforeach; ?>
		</ul>
	</section>

	<section class="specialized-content-column" aria-labelledby="patient-education-heading">
		<h2 id="patient-education-heading" class="specialized-content-heading"><?php esc_html_e( 'Patient Education', 'dukeahnmd' ); ?></h2>
		<p class="specialized-education-intro"><?php echo esc_html( $content['education_intro'] ); ?></p>
		<ul class="specialized-check-list specialized-education-list">
			<li class="specialized-video-group">
				<span><?php echo esc_html( $content['videos_heading'] ); ?></span>
				<ol>
					<?php foreach ( $content['videos'] as $video ) : ?>
						<li><a href="<?php echo esc_url( $video['url'] ); ?>"><?php echo esc_html( $video['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ol>
			</li>
		</ul>
		<?php get_template_part( 'template-parts/sections/patient-education-categories' ); ?>
	</section>
</div>
