<?php
/**
 * Homepage service and patient-education shortcuts.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$content = isset( $args['content']['services_education'] ) ? $args['content']['services_education'] : array();
?>
<section class="specialized-services">
	<div class="container services-education-grid">
		<div class="services-inner">
			<h2>Specialized Services</h2>
			<div class="cirlce-listing"><ul>
				<?php foreach ( $content['services'] as $service ) : ?>
					<li><a href="<?php echo esc_url( strpos( $service['url'], 'http' ) === 0 ? $service['url'] : home_url( $service['url'] ) ); ?>"><?php echo esc_html( $service['text'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<ul class="joints"><li><?php echo esc_html( $content['joint_title'] ); ?><ol type="a"><?php foreach ( $content['joints'] as $joint ) : ?><li><?php echo esc_html( $joint ); ?></li><?php endforeach; ?></ol></li></ul></div>
		</div>
		<div class="rightside">
			<h2>Patient Education</h2>
			<div class="cirlce-listing"><ul><?php foreach ( $content['education_left'] as $topic ) : ?><li><a href="<?php echo esc_url( home_url( '/specialized-services/' ) ); ?>"><?php echo esc_html( $topic ); ?></a></li><?php endforeach; ?></ul><ul><?php foreach ( $content['education_right'] as $topic ) : ?><li><a href="<?php echo esc_url( home_url( '/specialized-services/' ) ); ?>"><?php echo esc_html( $topic ); ?></a></li><?php endforeach; ?></ul></div>
		</div>
	</div>
</section>
