<?php
/**
 * Theme setup: supports, menus, image sizes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports, navigation menus, and image sizes.
 */
function crafted_setup() {
	load_theme_textdomain( 'crafted', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'html5',
		[
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);

	add_theme_support(
		'custom-logo',
		[
			'height'      => 32,
			'width'       => 32,
			'flex-height' => true,
			'flex-width'  => true,
		]
	);

	add_image_size( 'crafted-gallery', 400, 400, true );   // Gallery tile.

	register_nav_menus(
		[
			'primary' => esc_html__( 'Primary Menu', 'crafted' ),
			'footer'  => esc_html__( 'Footer Menu', 'crafted' ),
		]
	);
}
add_action( 'after_setup_theme', 'crafted_setup' );

add_filter( 'use_block_editor_for_post', '__return_false', 100 );
add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
add_filter( 'use_widgets_block_editor', '__return_false' );

/**
 * Drop the block editor stylesheets.
 */
function crafted_dequeue_block_styles() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'wp-img-auto-sizes-contain' );
}
add_action( 'wp_enqueue_scripts', 'crafted_dequeue_block_styles', 100 );

/**
 * Remove the theme.json global-styles output
 */
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
remove_action( 'in_admin_header', 'wp_global_styles_render_svg_filters' );

/**
 * Disable the WordPress emoji script, styles, and DNS prefetch.
 */
function crafted_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
	add_filter(
		'tiny_mce_plugins',
		function ( $plugins ) {
			return is_array( $plugins ) ? array_diff( $plugins, [ 'wpemoji' ] ) : [];
		}
	);
}
add_action( 'init', 'crafted_disable_emojis' );

/**
 * Strip the emoji DNS-prefetch hint (s.w.org) that WordPress adds to wp_head.
 */
function crafted_remove_emoji_dns_prefetch( $urls, $relation_type ) {
	if ( 'dns-prefetch' === $relation_type ) {
		$emoji_svg = apply_filters( 'emoji_svg_url', 'https://s.w.org/images/core/emoji/' );
		$urls      = array_diff( $urls, [ $emoji_svg ] );
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'crafted_remove_emoji_dns_prefetch', 10, 2 );

/**
 * Remove the WordPress version generator tag from wp_head and the feeds, so the
 * running WordPress version is not advertised.
 */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/**
 * Speculative loading.
 */
function crafted_speculation_rules( $config ) {
	return [
		'mode'      => 'prefetch',
		'eagerness' => 'conservative',
	];
}
add_filter( 'wp_speculation_rules_configuration', 'crafted_speculation_rules' );

/**
 * Stop other sites from embedding this site's content.
 */
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' );
remove_action( 'rest_api_init', 'wp_oembed_register_route' );

/**
 * Remove the REST API discovery links
 */
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );

/**
 * Disable RSS/Atom feeds.
 */
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );

/**
 * Answer any feed request with a short 410 message instead of feed XML.
 */
function crafted_disable_feeds() {
	wp_die(
		esc_html__( 'No feed is available for this site.', 'crafted' ),
		'',
		[ 'response' => 410 ]
	);
}
foreach ( [ 'do_feed', 'do_feed_rdf', 'do_feed_rss', 'do_feed_rss2', 'do_feed_atom', 'do_feed_rss2_comments', 'do_feed_atom_comments' ] as $crafted_feed_hook ) {
	add_action( $crafted_feed_hook, 'crafted_disable_feeds', 1 );
}

/**
 * Disable XML-RPC
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

/**
 * Drop the X-Pingback response header.
 */
function crafted_remove_xpingback_header( $headers ) {
	unset( $headers['X-Pingback'] );

	return $headers;
}
add_filter( 'wp_headers', 'crafted_remove_xpingback_header' );

/**
 * Remove pingback XML-RPC methods so the endpoint exposes nothing to call.
 */
function crafted_remove_xmlrpc_pingback( $methods ) {
	unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );

	return $methods;
}
add_filter( 'xmlrpc_methods', 'crafted_remove_xmlrpc_pingback' );
