<?php
/**
 * Import the bundled patient education categories, articles, and original media.
 * Run explicitly: php tools/import-patient-education.php --apply
 * Existing categories and articles are preserved on subsequent runs.
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 403 );
	exit;
}

if ( ! in_array( '--apply', $argv, true ) ) {
	fwrite( STDERR, "Usage: php tools/import-patient-education.php --apply\n" );
	exit( 1 );
}

// Historical imports must not queue publish-time pingbacks or enclosure requests.
define( 'WP_IMPORTING', true );
require dirname( __DIR__ ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

/** Stop the explicit import if a WordPress operation fails. */
function dukeahnmd_import_check( $result ) {
	if ( is_wp_error( $result ) ) {
		fwrite( STDERR, $result->get_error_message() . "\n" );
		exit( 1 );
	}
	return $result;
}

/** Import or reuse a bundled original image in the Media Library. */
function dukeahnmd_import_education_image( $image, $data_dir ) {
	$attachments = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'meta_key'       => '_dukeahnmd_source_url',
			'meta_value'     => $image['recovered_url'],
		)
	);

	if ( $attachments ) {
		return $attachments[0]->ID;
	}

	$temp_file = wp_tempnam( $image['file'] );
	if ( ! $temp_file || ! copy( $data_dir . $image['file'], $temp_file ) ) {
		fwrite( STDERR, 'Could not prepare the source image: ' . $image['file'] . "\n" );
		exit( 1 );
	}
	$attachment_id = media_handle_sideload( array( 'name' => $image['file'], 'tmp_name' => $temp_file ), 0 );
	if ( is_wp_error( $attachment_id ) ) {
		wp_delete_file( $temp_file );
		dukeahnmd_import_check( $attachment_id );
	}
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $image['alt'] );
	update_post_meta( $attachment_id, '_dukeahnmd_source_url', $image['recovered_url'] );
	if ( isset( $image['source_id'] ) ) {
		update_post_meta( $attachment_id, '_dukeahnmd_source_id', $image['source_id'] );
	}

	return $attachment_id;
}

/** Import a native post, leaving previously imported/editor-managed content intact. */
function dukeahnmd_import_education_post( $source, $term_ids, $data_dir ) {
	$existing = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'meta_key'       => '_dukeahnmd_source_url',
			'meta_value'     => $source['source_url'],
		)
	);

	if ( $existing || get_page_by_path( $source['slug'], OBJECT, 'post' ) ) {
		echo 'Article already exists; preserved editor changes: ' . $source['slug'] . "\n";
		return;
	}

	$replacements   = array();
	$attachment_ids = array();
	$unclassified_images = array();
	foreach ( $source['images'] as $image ) {
		$attachment_id = dukeahnmd_import_education_image( $image, $data_dir );
		$attachment_ids[] = $attachment_id;
		$replacements[ $image['original_url'] ] = wp_get_attachment_url( $attachment_id );
		if ( isset( $image['source_id'] ) ) {
			$replacements[ 'wp-image-' . $image['source_id'] ] = 'wp-image-' . $attachment_id;
		} else {
			$unclassified_images[ wp_get_attachment_url( $attachment_id ) ] = $attachment_id;
		}
	}

	$content = $source['content'];
	// Preserve legacy video references as editable links instead of displaying escaped iframe code.
	foreach ( isset( $source['legacy_embed_links'] ) ? $source['legacy_embed_links'] : array() as $link ) {
		$content = str_replace(
			$link['markup'],
			'<p><a href="' . esc_url( $link['url'] ) . '">' . esc_html( $link['label'] ) . '</a></p>',
			$content
		);
	}
	$unavailable_images = isset( $source['unavailable_images'] ) ? $source['unavailable_images'] : array();
	foreach ( $unavailable_images as $image ) {
		// Preserve the original reference in the fixture and post metadata, with captions in the body.
		$content = str_replace( $image['markup'], '', $content );
	}

	// The title band is the page H1; keep imported body titles below it.
	$content = preg_replace( '/<(\/?)h1(?=[\s>])/i', '<$1h2', $content );

	// Rebuild responsive images from local attachment metadata during rendering.
	// Legacy srcsets contain unavailable hosts and, sometimes, unrelated diagrams.
	$html = new WP_HTML_Tag_Processor( $content );
	while ( $html->next_tag( 'IMG' ) ) {
		$html->remove_attribute( 'srcset' );
		$html->remove_attribute( 'sizes' );
	}

	// Replace all references in one pass so local IDs cannot be remapped a second time.
	$content = strtr( $html->get_updated_html(), $replacements );
	// External source images have no attachment class; connect their local copies to WordPress.
	if ( $unclassified_images ) {
		$html = new WP_HTML_Tag_Processor( $content );
		while ( $html->next_tag( 'IMG' ) ) {
			$src = $html->get_attribute( 'src' );
			if ( isset( $unclassified_images[ $src ] ) ) {
				$html->add_class( 'wp-image-' . $unclassified_images[ $src ] );
			}
		}
		$content = $html->get_updated_html();
	}
	$category_slugs = isset( $source['categories'] ) ? $source['categories'] : array( $source['category'] );
	$post_categories = array();
	foreach ( $category_slugs as $slug ) {
		if ( ! isset( $term_ids[ $slug ] ) ) {
			fwrite( STDERR, 'Missing category mapping: ' . $slug . "\n" );
			exit( 1 );
		}
		$post_categories[] = $term_ids[ $slug ];
	}
	$post_id = dukeahnmd_import_check(
		wp_insert_post(
			wp_slash(
				array(
					'post_type'      => 'post',
					'post_status'    => 'publish',
					'post_title'     => $source['title'],
					'post_name'      => $source['slug'],
					'post_date'      => str_replace( 'T', ' ', $source['date'] ),
					'post_date_gmt'  => str_replace( 'T', ' ', $source['date_gmt'] ),
					'post_content'   => $content,
					'post_category'  => $post_categories,
					'comment_status' => 'closed',
					'ping_status'    => 'closed',
					'meta_input'     => array(
						'_dukeahnmd_source_id'  => $source['source_id'],
						'_dukeahnmd_source_url' => $source['source_url'],
					),
				)
			),
			true
		)
	);

	if ( $unavailable_images ) {
		update_post_meta( $post_id, '_dukeahnmd_unavailable_images', $unavailable_images );
	}

	foreach ( $attachment_ids as $attachment_id ) {
		if ( ! wp_get_post_parent_id( $attachment_id ) ) {
			dukeahnmd_import_check( wp_update_post( array( 'ID' => $attachment_id, 'post_parent' => $post_id ), true ) );
		}
	}
	echo 'Created article: ' . get_permalink( $post_id ) . "\n";
}

$data_dir = __DIR__ . '/data/patient-education/';
foreach ( glob( $data_dir . '*.json' ) as $fixture ) {
	$data     = json_decode( file_get_contents( $fixture ), true, 512, JSON_THROW_ON_ERROR );
	$term_ids = array();

	foreach ( $data['categories'] as $category ) {
		$existing = get_term_by( 'slug', $category['slug'], 'category' );
		if ( $existing ) {
			$term_ids[ $category['slug'] ] = (int) $existing->term_id;
			continue;
		}

		$created = dukeahnmd_import_check( wp_insert_term( $category['name'], 'category', array( 'slug' => $category['slug'] ) ) );
		$term_ids[ $category['slug'] ] = (int) $created['term_id'];
		add_term_meta( $created['term_id'], '_dukeahnmd_source_id', $category['source_id'], true );
		echo 'Created category: ' . $category['name'] . "\n";
	}

	foreach ( $data['posts'] as $source ) {
		dukeahnmd_import_education_post( $source, $term_ids, $data_dir );
	}
}
