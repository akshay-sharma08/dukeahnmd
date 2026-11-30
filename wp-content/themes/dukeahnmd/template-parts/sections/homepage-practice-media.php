<?php
/**
 * Telehealth, Mako information, and patient testimonial links.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$media = isset( $args['content'] ) ? $args['content'] : array();
?>
<div class="telehealth-notice"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/' . $media['telehealth']['image'] ) ); ?>" width="678" height="370" alt="<?php echo esc_attr( $media['telehealth']['alt'] ); ?>"></div>
<div class="mako-feature">
	<div class="mako-visual">
		<img class="mako-robot" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/' . $media['mako_image']['image'] ) ); ?>" width="184" height="233" alt="<?php echo esc_attr( $media['mako_image']['alt'] ); ?>">
		<?php $video = $media['videos'][0]; ?>
		<div class="video-card"><a href="<?php echo esc_url( $video['url'] ); ?>" target="_blank" rel="noopener noreferrer"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/youtube-icon.png' ) ); ?>" width="57" height="57" alt="Watch on YouTube"></a><p><?php echo esc_html( $video['title'] ); ?></p></div>
	</div>
	<div class="mako-copy">
		<p><?php echo esc_html( $media['mako_text'] ); ?></p>
		<p class="learn-more-label">To learn more</p>
		<a class="stryker-link" href="<?php echo esc_url( $media['stryker'] ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/stryker-learn-more.jpg' ) ); ?>" width="102" height="105" alt="Click button for Meko services"></a>
	</div>
</div>
<h2 class="testimonials-heading">PATIENT TESTIMONIALS</h2>
<div class="testimonial-grid">
	<?php foreach ( array_slice( $media['videos'], 1 ) as $video ) : ?>
		<article class="video-card"><a href="<?php echo esc_url( $video['url'] ); ?>" target="_blank" rel="noopener noreferrer"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/youtube-icon.png' ) ); ?>" width="57" height="57" alt="Watch on YouTube"></a><p><?php echo esc_html( $video['title'] ); ?></p></article>
	<?php endforeach; ?>
</div>
<p class="results-disclaimer"><?php echo esc_html( $media['disclaimer'] ); ?></p>
