<?php
/**
 * Three original CareTracker, appointment, and insurance panels.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$panels = isset( $args['content']['calls_to_action']['panels'] ) ? $args['content']['calls_to_action']['panels'] : array();
?>
<section class="three-colum" aria-label="Patient resources">
	<?php foreach ( $panels as $index => $panel ) : ?>
		<article class="tc-bx color-<?php echo esc_attr( array( 'one', 'two', 'three' )[ $index ] ); ?>">
			<h2><span class="cta-icon cta-icon--<?php echo esc_attr( array( 'portal', 'calendar', 'insurance' )[ $index ] ); ?>" aria-hidden="true">
				<?php if ( 0 === $index ) : ?><svg viewBox="0 0 24 24"><path d="M6 2.5h8l4 4v15H6zM14 2.5v4h4M9 11h6M9 14h6M9 17h6"/></svg><?php elseif ( 1 === $index ) : ?><svg viewBox="0 0 24 24"><path d="M5 4.5h14v16H5zM8 2v5M16 2v5M5 9h14M8.5 14l2.2 2.2 4.8-4.8"/></svg><?php else : ?><svg viewBox="0 0 24 24"><path d="m5 12.5 4.2 4.2L19 7"/></svg><?php endif; ?>
			</span><?php echo esc_html( $panel['title'] ); ?></h2>
			<?php if ( $panel['text'] ) : ?><p class="getcntnt"><?php echo esc_html( $panel['text'] ); ?></p><?php else : ?><div class="cta-spacer" aria-hidden="true"></div><?php endif; ?>
			<a class="white-btn" href="<?php echo esc_url( strpos( $panel['url'], 'http' ) === 0 ? $panel['url'] : home_url( $panel['url'] ) ); ?>"><?php echo esc_html( $panel['button'] ); ?></a>
		</article>
	<?php endforeach; ?>
</section>
