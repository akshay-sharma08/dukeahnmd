<?php
/**
 * Original homepage physician, office, and practice media section.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$home    = isset( $args['content'] ) ? $args['content'] : dukeahnmd_homepage_content();
$profile = $home['introduction'];
?>
<section class="about-wrapper home-introduction">
	<div class="container">
		<div class="about-grid">
			<div class="about-profile">
				<div class="doctor-heading">
					<h1><?php echo esc_html( $profile['name'] ); ?></h1>
					<h2><?php echo esc_html( $profile['credential'] ); ?></h2>
				</div>
				<div class="doctor-img"><div class="doctor-frame"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/' . $profile['portrait'] ) ); ?>" width="330" height="413" alt="Duke Ahn, M.D. (Board Certified in Orthopaedic Surgery)"></div></div>
				<div class="office-details">
					<?php foreach ( array( $profile['office'], $profile['hours'] ) as $block ) : ?>
						<div class="office-block">
							<h3><?php echo esc_html( $block['heading'] ); ?></h3>
							<ol><?php foreach ( $block['lines'] as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ol>
						</div>
					<?php endforeach; ?>
				</div>
				<p class="physician-quote"><?php echo esc_html( $profile['quote'] ); ?></p>
				<div class="certification-badges">
					<?php foreach ( $profile['badges'] as $badge ) : ?>
						<a href="https://mycertifiedorthopaedicsurgeon.org" target="_blank" rel="noopener noreferrer"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/' . $badge['image'] ) ); ?>" width="150" height="150" alt="<?php echo esc_attr( $badge['alt'] ); ?>"></a>
					<?php endforeach; ?>
				</div>
				<div class="prohealth-copy">
					<p><?php echo esc_html( $profile['affiliation'] ); ?></p>
					<h3>Visit our web-site at <a href="<?php echo esc_url( $profile['prohealth'] ); ?>" target="_blank" rel="noopener noreferrer">www.prohealthpartners.com</a></h3>
					<h3>Notice of Privacy Practices <a href="<?php echo esc_url( get_theme_file_uri( '/' . $profile['privacy'] ) ); ?>" target="_blank" rel="noopener noreferrer">( Click here )</a></h3>
				</div>
			</div>
			<div class="about-practice">
				<?php get_template_part( 'template-parts/sections/homepage', 'practice-media', array( 'content' => $home['practice_media'] ) ); ?>
			</div>
		</div>
	</div>
</section>
