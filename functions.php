<?php
/**
 * Crafted theme functions and definitions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

if ( ! defined( 'CRAFTED_VERSION' ) ) {
	define( 'CRAFTED_VERSION', '1.0.1' );
}

define( 'CRAFTED_DIR', get_template_directory() );
define( 'CRAFTED_URI', get_template_directory_uri() );

if ( ! isset( $content_width ) ) {
	$content_width = 1200;
}

$crafted_editor_request = is_admin()
	|| isset( $GLOBALS['wp_customize'] )
	|| ( defined( 'DOING_CRON' ) && DOING_CRON )
	|| ( defined( 'WP_CLI' ) && WP_CLI )
	|| ( defined( 'REST_REQUEST' ) && REST_REQUEST );

require CRAFTED_DIR . '/inc/setup.php';
require CRAFTED_DIR . '/inc/template-functions.php';
require CRAFTED_DIR . '/inc/template-tags.php';
require CRAFTED_DIR . '/inc/navigation.php';
require CRAFTED_DIR . '/inc/query-filters.php';
require CRAFTED_DIR . '/inc/schema.php';
require CRAFTED_DIR . '/inc/shortcodes.php';
require CRAFTED_DIR . '/inc/gallery.php';
require CRAFTED_DIR . '/inc/rest-contact.php';
require CRAFTED_DIR . '/inc/enqueue.php';

if ( $crafted_editor_request ) {
	require CRAFTED_DIR . '/inc/term-meta.php';
	require CRAFTED_DIR . '/inc/meta-boxes.php';
	require CRAFTED_DIR . '/inc/customizer.php';
}
unset( $crafted_editor_request );
