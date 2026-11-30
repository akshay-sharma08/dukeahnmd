<?php
/**
 * Physician identity, portrait, and published biography.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$content = isset( $args['content'] ) && is_array( $args['content'] ) ? $args['content'] : array();
?>
<div class="physician-info-grid">
	<section class="physician-info-profile" aria-labelledby="physician-info-name">
		<div class="physician-info-identity">
			<h2 id="physician-info-name"><?php echo esc_html( $content['name'] ); ?></h2>
			<p><?php echo esc_html( $content['credential'] ); ?></p>
		</div>
		<figure class="physician-info-portrait">
			<div class="doctor-frame">
				<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/' . $content['portrait'] ) ); ?>" width="330" height="413" alt="<?php esc_attr_e( 'Duke Ahn, M.D.', 'dukeahnmd' ); ?>" fetchpriority="high">
			</div>
		</figure>
	</section>

	<section class="physician-info-biography" aria-label="<?php esc_attr_e( 'Biography', 'dukeahnmd' ); ?>">
		<?php foreach ( $content['biography'] as $paragraph ) : ?>
			<p><?php echo esc_html( $paragraph ); ?></p>
		<?php endforeach; ?>
	</section>
</div>
