<?php
/**
 * Utility helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a Customizer value with the registered default.
 */
function crafted_option( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * Permalink to the Contact page (falls back to the home URL)
 */
function crafted_contact_url() {
	static $url = null;

	if ( null !== $url ) {
		return $url;
	}

	$page_id = get_transient( 'crafted_contact_page_id' );

	if ( false === $page_id ) {
		$page    = get_page_by_path( 'contact' );
		$page_id = $page ? (int) $page->ID : 0;
		set_transient( 'crafted_contact_page_id', $page_id, WEEK_IN_SECONDS );
	}

	$page_id = (int) $page_id;
	$url     = $page_id ? get_permalink( $page_id ) : home_url( '/' );

	if ( ! $url ) {
		$url = home_url( '/' );
	}

	return $url;
}

/**
 * Drop the cached Contact page lookup when a page changes.
 */
function crafted_flush_page_lookups( $post_id = 0 ) {
	if ( $post_id && 'page' !== get_post_type( $post_id ) ) {
		return;
	}
	delete_transient( 'crafted_contact_page_id' );
}
add_action( 'save_post_page', 'crafted_flush_page_lookups' );
add_action( 'before_delete_post', 'crafted_flush_page_lookups' );
add_action( 'trashed_post', 'crafted_flush_page_lookups' );
add_action( 'untrashed_post', 'crafted_flush_page_lookups' );

/**
 * Whether to show an "Updated" indicator
 */
function crafted_show_updated( $post_id = null ) {
	$post_id   = $post_id ? $post_id : get_the_ID();
	$published = (int) get_post_time( 'U', true, $post_id );
	$modified  = (int) get_post_modified_time( 'U', true, $post_id );

	return ( $modified - $published ) > DAY_IN_SECONDS;
}

/**
 * All products that have a downloadable file, grouped by category name.
 */
function crafted_get_download_products() {
	$cached = get_transient( 'crafted_downloads' );
	$stale  = ( is_array( $cached ) && isset( $cached['expires'], $cached['data'] ) ) ? $cached : null;

	if ( $stale && time() < (int) $stale['expires'] ) {
		return $stale['data'];
	}

	if ( $stale && ! wp_cache_add( 'crafted_downloads_lock', 1, 'crafted', MINUTE_IN_SECONDS ) ) {
		return $stale['data'];
	}

	$query = new WP_Query(
		[
			'post_type'              => 'post',
			'posts_per_page'         => (int) apply_filters( 'crafted_downloads_limit', 500 ),
			'no_found_rows'          => true,
			'ignore_sticky_posts'    => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => true,
			'meta_query'             => [
				[
					'key'     => 'crafted_filename',
					'compare' => 'EXISTS',
				],
			],
		]
	);

	$attachment_ids = [];
	foreach ( $query->posts as $post ) {
		$attachment_id = (int) get_post_meta( $post->ID, 'crafted_filename', true );
		if ( $attachment_id ) {
			$attachment_ids[ $post->ID ] = $attachment_id;
		}
	}

	if ( $attachment_ids ) {
		_prime_post_caches( array_values( array_unique( $attachment_ids ) ), false, true );
	}

	$grouped = [];
	foreach ( $query->posts as $post ) {
		$attachment_id = isset( $attachment_ids[ $post->ID ] ) ? $attachment_ids[ $post->ID ] : 0;
		$file_url      = $attachment_id ? wp_get_attachment_url( $attachment_id ) : '';
		if ( ! $file_url ) {
			continue;
		}
		$cats     = get_the_category( $post->ID );
		$cat_name = ! empty( $cats ) ? $cats[0]->name : esc_html__( 'Other', 'crafted' );

		$desc = (string) get_post_meta( $post->ID, 'crafted_overview', true );
		if ( '' === trim( wp_strip_all_tags( $desc ) ) ) {
			$desc = (string) get_post_meta( $post->ID, 'crafted_subtitle', true );
		}
		if ( '' === trim( wp_strip_all_tags( $desc ) ) ) {
			$desc = '' !== trim( (string) $post->post_excerpt )
				? $post->post_excerpt
				: wp_trim_words(
					wp_strip_all_tags( strip_shortcodes( $post->post_content ) ),
					(int) apply_filters( 'excerpt_length', 55 )
				);
		}
		$desc = wp_strip_all_tags( (string) $desc );

		$size   = (string) get_post_meta( $post->ID, 'crafted_file_size', true );
		$format = (string) get_post_meta( $post->ID, 'crafted_file_format', true );
		if ( '' === $format ) {
			$format = strtoupper( pathinfo( wp_parse_url( $file_url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
		}

		$grouped[ $cat_name ][] = [
			'id'       => $post->ID,
			'title'    => get_the_title( $post ),
			'excerpt'  => $desc,
			'file_url' => $file_url,
			'version'  => (string) get_post_meta( $post->ID, 'crafted_version', true ),
			'size'     => $size,
			'format'   => $format,
			'accent'   => ! empty( $cats ) ? crafted_get_category_accent( $cats[0]->term_id ) : 'zinc',
		];
	}

	$hard_ttl = wp_using_ext_object_cache() ? DAY_IN_SECONDS : ( 2 * HOUR_IN_SECONDS );

	set_transient(
		'crafted_downloads',
		[
			'expires' => time() + HOUR_IN_SECONDS,
			'data'    => $grouped,
		],
		$hard_ttl
	);

	return $grouped;
}

/**
 * Accent colour slug for a category term from term meta
 */
function crafted_get_category_accent( $term_id ) {
	$stored = get_term_meta( $term_id, 'crafted_accent', true );
	if ( $stored && array_key_exists( $stored, crafted_accent_palette() ) ) {
		return $stored;
	}

	$cycle = [ 'violet', 'emerald', 'amber' ];

	return $cycle[ absint( $term_id ) % 3 ];
}

/**
 * Utility classes for an accent-coloured icon tile.
 */
function crafted_accent_tile_classes( $accent, $bordered = false ) {
	$tailwind = [ 'violet', 'emerald', 'amber', 'blue', 'rose', 'teal' ];

	if ( ! in_array( $accent, $tailwind, true ) ) {
		return 'bg-zinc-900 text-white border-zinc-900';
	}

	return sprintf(
		$bordered ? 'bg-%1$s-50 text-%1$s-600 border border-%1$s-100' : 'bg-%1$s-50 text-%1$s-600 border-%1$s-100',
		$accent
	);
}

/**
 * Map of accent slug => [base hex, soft hex].
 */
function crafted_accent_palette( $slug = null ) {
	$palette = [
		'ink'     => [ '#18181b', '#f4f4f5' ],
		'violet'  => [ '#7c3aed', '#f5f3ff' ],
		'emerald' => [ '#059669', '#ecfdf5' ],
		'amber'   => [ '#ca8a04', '#fefce8' ],
		'blue'    => [ '#2563eb', '#eff6ff' ],
		'rose'    => [ '#e11d48', '#fff1f2' ],
		'teal'    => [ '#0d9488', '#f0fdfa' ],
	];

	if ( null === $slug ) {
		return $palette;
	}

	return isset( $palette[ $slug ] ) ? $palette[ $slug ] : $palette['ink'];
}

/**
 * The [accent, soft] hex pair for the current template
 */
function crafted_get_context_accent() {
	if ( is_category() ) {
		return crafted_accent_palette( crafted_get_category_accent( (int) get_queried_object_id() ) );
	}
	if ( is_tag() ) {
		return crafted_accent_palette( 'blue' );
	}
	if ( is_search() ) {
		return crafted_accent_palette( 'rose' );
	}
	if ( is_date() || is_author() || is_archive() ) {
		return crafted_accent_palette( 'teal' );
	}
	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) ) {
			return crafted_accent_palette( crafted_get_category_accent( $cats[0]->term_id ) );
		}
	}

	return crafted_accent_palette( 'ink' );
}

/**
 * Inline style attribute setting --accent / --accent-soft
 */
function crafted_accent_style_attr() {
	list( $accent, $soft ) = crafted_get_context_accent();
	if ( '#18181b' === $accent ) {
		return '';
	}

	return ' style="' . esc_attr( '--accent:' . $accent . ';--accent-soft:' . $soft . ';' ) . '"';
}

/**
 * Inline SVG icon markup from a fixed map
 */
function crafted_get_icon( $name, $size = 16, $class = '' ) {
	$paths = [
		'grid'      => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>',
		'book'      => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
		'layers'    => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
		'folder'    => '<path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"/>',
		'hashtag'   => '<line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/>',
		'calendar'  => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
		'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'arrow'     => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
		'search'    => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
		'download'  => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/>',
		'menu'      => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
		'close'     => '<path d="M18 6 6 18M6 6l12 12"/>',
		'mail'      => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 5L2 7"/>',
		'link'      => '<path d="M10 13a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"/>',
		'external'  => '<path d="M7 17 17 7"/><path d="M7 7h10v10"/>',
		'headset'   => '<path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/>',
		'megaphone' => '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
		'briefcase' => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
		'chat'      => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
		'pin'       => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'refresh'   => '<path d="M3 12a9 9 0 0 1 15-6.7L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15 6.7L3 16"/><path d="M3 21v-5h5"/>',
		'check'     => '<path d="M20 6 9 17l-5-5"/>',
		'play'      => '<circle cx="12" cy="12" r="9"/><path d="M10 8.5l5 3.5-5 3.5z"/>',
		'box'       => '<path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>',
		'x'         => '<path d="M18.9 2H22l-7.6 8.7L23 22h-6.9l-5.4-7-6.2 7H1.3l8.1-9.3L1 2h7l4.9 6.5L18.9 2z" fill="currentColor" stroke="none"/>',
		'telegram'  => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
		'reddit'    => '<circle cx="12" cy="13" r="7"/><circle cx="9.3" cy="12.5" r="1"/><circle cx="14.7" cy="12.5" r="1"/><path d="M9.3 15.5c1.6 1 3.8 1 5.4 0"/><path d="M13 6.5 14 3l3 .8"/><circle cx="19" cy="4.2" r="1.1"/>',
		'github'    => '<path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.9a3.4 3.4 0 0 0-1-2.6c3-.3 6.2-1.5 6.2-6.7A5.2 5.2 0 0 0 20 4.8 4.9 4.9 0 0 0 19.9 1S18.7.6 16 2.5a13.4 13.4 0 0 0-7 0C6.3.6 5.1 1 5.1 1A4.9 4.9 0 0 0 5 4.8 5.2 5.2 0 0 0 3.6 8.4c0 5.2 3.2 6.4 6.2 6.7a3.4 3.4 0 0 0-1 2.6V22"/>',
		'follow'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>',
		'bolt'      => '<path d="M13 2 3 14h9l-1 8 10-12h-9z"/>',
		'lock'      => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
	];

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	$fill_none = ( 'x' === $name ) ? '' : ' fill="none"';

	return sprintf(
		'<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24"%3$s stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%4$s</svg>',
		esc_attr( $class ),
		(int) $size,
		$fill_none,
		$paths[ $name ]
	);
}

/**
 * Icon keys offered to editors as a product icon
 */
function crafted_icon_keys() {
	return [
		'folder', 'box', 'bolt', 'lock', 'layers', 'grid', 'book', 'download',
		'search', 'chat', 'briefcase', 'megaphone', 'headset', 'play', 'link',
		'check', 'clock', 'calendar', 'refresh', 'mail', 'github', 'pin', 'hashtag',
	];
}

/**
 * The icon key for a product, falling back to 'folder'.
 */
function crafted_product_icon( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$key     = (string) get_post_meta( $post_id, 'crafted_icon', true );

	return ( '' !== $key && '' !== crafted_get_icon( $key ) ) ? $key : 'folder';
}

/**
 * Flush theme transients when product content changes.
 */
function crafted_flush_caches( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	delete_transient( 'crafted_downloads' );
	wp_cache_delete( 'crafted_downloads_lock', 'crafted' );
}
add_action( 'save_post_post', 'crafted_flush_caches' );

/**
 * Flush on delete, but only for products.
 */
function crafted_flush_caches_on_delete( $post_id ) {
	if ( 'post' !== get_post_type( $post_id ) ) {
		return;
	}
	crafted_flush_caches( $post_id );
}
add_action( 'before_delete_post', 'crafted_flush_caches_on_delete' );
add_action( 'trashed_post', 'crafted_flush_caches_on_delete' );
