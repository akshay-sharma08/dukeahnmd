<?php
/**
 * The original three-image practice carousel.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slides = isset( $args['content']['carousel']['slides'] ) ? $args['content']['carousel']['slides'] : array();
?>
<section class="home-highlights" aria-label="Practice highlights">
	<div class="container">
		<div class="home-carousel" data-home-carousel role="region" aria-roledescription="carousel" aria-label="Practice highlights">
			<div class="home-carousel__slides" aria-live="off">
				<?php foreach ( $slides as $index => $slide ) : ?>
					<?php $is_active = 2 === $index; ?>
					<div class="home-carousel__slide<?php echo $is_active ? ' is-active' : ''; ?>" data-carousel-slide role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%1$d of %2$d', $index + 1, count( $slides ) ) ); ?>" aria-hidden="<?php echo $is_active ? 'false' : 'true'; ?>" <?php echo $is_active ? '' : 'inert'; ?>>
						<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/' . $slide['image'] ) ); ?>" width="980" height="653" alt="<?php echo esc_attr( $slide['alt'] ); ?>">
						<div class="carousel-caption"><h2><?php echo esc_html( $slide['title'] ); ?></h2><p><?php echo esc_html( $slide['text'] ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="home-carousel__controls" role="group" aria-label="Choose a practice highlight" hidden>
				<?php foreach ( $slides as $index => $slide ) : ?>
					<button class="carousel-indicator" type="button" data-carousel-indicator="<?php echo esc_attr( (string) $index ); ?>" aria-label="Show highlight <?php echo esc_attr( (string) ( $index + 1 ) ); ?>" aria-pressed="<?php echo 2 === $index ? 'true' : 'false'; ?>"><span aria-hidden="true"></span></button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
