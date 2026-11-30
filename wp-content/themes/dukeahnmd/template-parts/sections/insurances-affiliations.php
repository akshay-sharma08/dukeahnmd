<?php
/**
 * Three-column insurance and affiliation directory.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$content = isset( $args['content'] ) && is_array( $args['content'] ) ? $args['content'] : array();
?>
<div class="insurances-grid">
	<?php foreach ( $content as $column ) : ?>
		<div class="insurances-column">
			<?php foreach ( $column as $section ) : ?>
				<section class="insurances-section insurances-section--<?php echo esc_attr( $section['id'] ); ?>" aria-labelledby="insurance-<?php echo esc_attr( $section['id'] ); ?>">
					<h2 id="insurance-<?php echo esc_attr( $section['id'] ); ?>"><?php echo esc_html( $section['heading'] ); ?></h2>
					<?php if ( ! empty( $section['items'] ) ) : ?>
						<ul class="insurances-list">
							<?php foreach ( $section['items'] as $item ) : ?>
								<li>
									<span class="insurances-list__check" aria-hidden="true">✓</span>
									<?php if ( ! empty( $item['url'] ) ) : ?>
										<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $item['label'] ); ?>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</section>
			<?php endforeach; ?>
		</div>
	<?php endforeach; ?>
</div>
