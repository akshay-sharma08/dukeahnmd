<?php
/**
 * Reusable post summary for the native posts index and archives.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'content-entry' ); ?>>
	<header class="entry-header">
		<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	</header>
	<?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
		<a class="entry-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'large', array( 'alt' => '' ) ); ?></a>
	<?php endif; ?>
	<div class="entry-summary"><?php the_excerpt(); ?></div>
</article>
