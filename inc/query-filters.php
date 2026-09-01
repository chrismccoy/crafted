<?php
/**
 * Query side helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Close comments and pings on posts
 */
function crafted_comments_closed_on_posts( $open, $post_id ) {
	if ( 'post' === get_post_type( $post_id ) ) {
		return false;
	}

	return $open;
}
add_filter( 'comments_open', 'crafted_comments_closed_on_posts', 10, 2 );
add_filter( 'pings_open', 'crafted_comments_closed_on_posts', 10, 2 );

/**
 * Limit front end search to posts
 */
function crafted_search_products_only( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post_type', 'post' );
	}
}
add_action( 'pre_get_posts', 'crafted_search_products_only' );

/**
 * Redirect the query-string search form (/?s=folio) to the pretty search URL.
 */
function crafted_pretty_search_redirect( $wp ) {
	if ( is_admin() || wp_doing_ajax() || ! isset( $_GET['s'] ) ) {
		return;
	}

	if ( ! get_option( 'permalink_structure' ) ) {
		return;
	}

	$search = isset( $wp->query_vars['s'] ) ? $wp->query_vars['s'] : '';

	if ( '' !== trim( (string) $search ) ) {
		wp_safe_redirect( get_search_link( $search ), 301 );
		exit;
	}
}
add_action( 'parse_request', 'crafted_pretty_search_redirect' );
