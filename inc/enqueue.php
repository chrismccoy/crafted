<?php
/**
 * Front end styles and scripts.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cache busting version for an asset.
 */
function crafted_asset_version( $relative_path ) {
	static $cache = [];

	if ( isset( $cache[ $relative_path ] ) ) {
		return $cache[ $relative_path ];
	}

	$live = ( defined( 'WP_DEBUG' ) && WP_DEBUG ) || ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG );

	$live = (bool) apply_filters( 'crafted_live_asset_versions', $live, $relative_path );

	$version = CRAFTED_VERSION;
	if ( $live ) {
		$abs = CRAFTED_DIR . '/' . ltrim( $relative_path, '/' );
		if ( file_exists( $abs ) ) {
			$version = (string) filemtime( $abs );
		}
	}

	$cache[ $relative_path ] = $version;

	return $version;
}

/**
 * Whether any front end markup will actually render a Font Awesome glyph.
 */
function crafted_uses_fontawesome() {
	$cached = get_transient( 'crafted_uses_fa' );
	if ( false !== $cached ) {
		return (bool) $cached;
	}

	$uses = '' !== trim( (string) crafted_option( 'crafted_tagline_icon', '' ) )
		&& '' !== trim( (string) crafted_option( 'crafted_tagline_text', '' ) );

	if ( ! $uses ) {
		foreach ( [ 'primary', 'footer' ] as $location ) {
			if ( ! has_nav_menu( $location ) ) {
				continue;
			}
			$items = wp_get_nav_menu_items( get_nav_menu_locations()[ $location ] );
			foreach ( (array) $items as $item ) {
				if ( '' !== crafted_get_menu_item_icon( $item->ID ) ) {
					$uses = true;
					break 2;
				}
			}
		}
	}

	set_transient( 'crafted_uses_fa', $uses ? 1 : 0, WEEK_IN_SECONDS );

	return $uses;
}

/**
 * Drop the Font Awesome decision cache when menus or the tagline change.
 */
function crafted_flush_fontawesome_cache() {
	delete_transient( 'crafted_uses_fa' );
}
add_action( 'wp_update_nav_menu', 'crafted_flush_fontawesome_cache' );
add_action( 'wp_delete_nav_menu', 'crafted_flush_fontawesome_cache' );
add_action( 'customize_save_after', 'crafted_flush_fontawesome_cache' );
add_action( 'after_switch_theme', 'crafted_flush_fontawesome_cache' );

/**
 * Handles that should load without blocking the first paint.
 */
function crafted_async_style_handles() {
	return [ 'crafted-fonts', 'crafted-fontawesome' ];
}

/**
 * Load the third-party stylesheets asynchronously, with a noscript fallback.
 */
function crafted_async_style_tag( $tag, $handle ) {
	if ( is_admin() || ! in_array( $handle, crafted_async_style_handles(), true ) ) {
		return $tag;
	}

	$async = preg_replace(
		'/rel=([\'"])stylesheet\\1/',
		'rel=$1preload$1 as=$1style$1 onload=$1this.onload=null;this.rel=&#39;stylesheet&#39;$1',
		$tag,
		1
	);

	if ( null === $async || $async === $tag ) {
		return $tag;
	}

	$fallback = preg_replace( '/\sid=([\'"])[^\'"]*\\1/', '', $tag, 1 );

	return $async . '<noscript>' . $fallback . '</noscript>' . "\n";
}
add_filter( 'style_loader_tag', 'crafted_async_style_tag', 10, 2 );

/**
 * Enqueue styles and scripts.
 */
function crafted_scripts() {
	$uses_fontawesome = crafted_uses_fontawesome();

	wp_enqueue_style(
		'crafted-fonts',
		'https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500&display=swap',
		[],
		null
	);

	if ( $uses_fontawesome ) {
		wp_enqueue_style(
			'crafted-fontawesome',
			'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
			[],
			'6.5.2'
		);
	}

	wp_enqueue_style(
		'crafted-style',
		CRAFTED_URI . '/assets/css/theme.css',
		[],
		crafted_asset_version( 'assets/css/theme.css' )
	);

	wp_enqueue_script(
		'crafted-navigation',
		CRAFTED_URI . '/assets/js/navigation.js',
		[],
		crafted_asset_version( 'assets/js/navigation.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	if ( is_singular( 'post' ) ) {
		wp_enqueue_script(
			'crafted-product-tabs',
			CRAFTED_URI . '/assets/js/product-tabs.js',
			[],
			crafted_asset_version( 'assets/js/product-tabs.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
	}

	if ( is_page() && ! is_page( [ 'downloads', 'contact' ] ) ) {
		wp_enqueue_script(
			'crafted-scrollspy',
			CRAFTED_URI . '/assets/js/scrollspy.js',
			[],
			crafted_asset_version( 'assets/js/scrollspy.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
	}

	if ( is_page( 'downloads' ) ) {
		wp_enqueue_script(
			'crafted-download-filter',
			CRAFTED_URI . '/assets/js/download-filter.js',
			[],
			crafted_asset_version( 'assets/js/download-filter.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
	}

	if ( is_page( 'contact' ) ) {
		wp_enqueue_script(
			'crafted-contact',
			CRAFTED_URI . '/assets/js/contact.js',
			[],
			crafted_asset_version( 'assets/js/contact.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
		wp_localize_script(
			'crafted-contact',
			'craftedContact',
			[
				'endpoint' => esc_url_raw( rest_url( 'crafted/v1/contact' ) ),
				'nonceUrl' => esc_url_raw( rest_url( 'crafted/v1/nonce' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
			]
		);
	}

	if ( is_singular() && comments_open() && (int) get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'crafted_scripts' );

/**
 * Preconnect to the third-party hosts
 */
function crafted_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}

	$urls[] = [
		'href' => 'https://fonts.googleapis.com',
		'crossorigin',
	];
	$urls[] = [
		'href' => 'https://fonts.gstatic.com',
		'crossorigin',
	];

	if ( crafted_uses_fontawesome() ) {
		$urls[] = [
			'href' => 'https://cdnjs.cloudflare.com',
			'crossorigin',
		];
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'crafted_resource_hints', 10, 2 );
